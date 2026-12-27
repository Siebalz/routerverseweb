<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Models\VpnAccount;
use App\Services\OrderActivator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

/** Jalankan: php artisan test --filter=MikhmonVpnBundleTest */
class MikhmonVpnBundleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'provisioning.docker.base_domain' => 'mikhmonverse.my.id',
            'provisioning.docker.price' => 10000,
            'provisioning.docker.gate' => false,
            'vpn.bundle.server' => 'idn1',
            'vpn.servers.idn1.api.host' => '127.0.0.1',
            'vpn.servers.idn1.api.user' => 'uji',
            'vpn.servers.idn1.api.port' => 1, // tidak ada yang mendengar: sinkron gagal dan dicatat, bukan dilempar
        ]);
    }

    protected function pesan(User $user, string $sub = 'tokobale'): Order
    {
        $this->actingAs($user)->post(route('hosting.store'), ['subdomain' => $sub])->assertRedirect();

        return Order::where('service_name', 'Mikhmon Online')->latest('id')->firstOrFail();
    }

    public function test_order_mikhmon_membuat_vpn_api_gratis_menunggu_bayar(): void
    {
        $order = $this->pesan(User::factory()->create());

        $vpn = VpnAccount::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $vpn->status);
        $this->assertSame('mikhmon', $vpn->plan);
        $this->assertSame(0, (int) $vpn->price);
        $this->assertSame('tokobale', $vpn->username);
        $this->assertSame(1, $vpn->ports()->count());
        $this->assertSame(8728, (int) $vpn->ports()->first()->target_port);
        $this->assertNull($vpn->ports()->first()->public_port); // dibagikan saat aktif
    }

    public function test_bayar_mengaktifkan_vpn_dan_membagikan_port_publik(): void
    {
        Bus::fake(); // jangan jalankan job Docker
        $order = $this->pesan(User::factory()->create());

        app(OrderActivator::class)->activate($order, 'diproses');

        $vpn = VpnAccount::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('active', $vpn->status);
        $this->assertNotNull($vpn->ports()->first()->public_port);
        $this->assertTrue($vpn->expired_at->equalTo($order->fresh()->expired_at));
    }

    public function test_perpanjang_pesanan_mikhmon_ikut_memperpanjang_vpn(): void
    {
        Bus::fake();
        $order = $this->pesan(User::factory()->create());
        $activator = app(OrderActivator::class);
        $activator->activate($order, 'diproses');
        $sebelum = VpnAccount::where('order_id', $order->id)->firstOrFail()->expired_at;

        $order->fresh()->renewForOneMonth();
        $activator->applyVpn($order->fresh());

        $this->assertTrue(VpnAccount::where('order_id', $order->id)->firstOrFail()->expired_at->gt($sebelum));
    }

    public function test_vpn_bonus_tidak_ditawarkan_dan_tidak_bisa_diperpanjang_terpisah(): void
    {
        $user = User::factory()->create();
        $order = $this->pesan($user);
        $vpn = VpnAccount::where('order_id', $order->id)->firstOrFail();

        $this->actingAs($user)->get(route('vpn.create'))->assertOk()->assertDontSee('API untuk Mikhmon (gratis)');
        $this->actingAs($user)->post(route('vpn.renew', $vpn))->assertSessionHas('error');
        $this->assertSame($order->id, $vpn->fresh()->order_id);
    }

    public function test_tanpa_server_vpn_siap_pesanan_mikhmon_tetap_jalan(): void
    {
        config(['vpn.servers.idn1.api.host' => '']);

        $order = $this->pesan(User::factory()->create());

        $this->assertSame('pending', $order->status);
        $this->assertSame(0, VpnAccount::where('order_id', $order->id)->count());
    }

    public function test_username_bentrok_diberi_akhiran_angka(): void
    {
        $lain = User::factory()->create();
        VpnAccount::create([
            'user_id' => $lain->id, 'server' => 'idn1', 'plan' => 'port1', 'username' => 'tokobale', 'password' => 'abc12345',
            'port_type' => 'api', 'target_port' => 8728, 'price' => 2000, 'status' => 'pending',
        ]);

        $order = $this->pesan(User::factory()->create(), 'tokobale');

        $vpn = VpnAccount::where('order_id', $order->id)->firstOrFail();
        $this->assertNotSame('tokobale', $vpn->username);
        $this->assertStringStartsWith('tokobale', $vpn->username);
    }

    public function test_halaman_kelola_menampilkan_mikhmon_dan_vpn_bonus_hanya_untuk_pemilik(): void
    {
        $user = User::factory()->create();
        $order = $this->pesan($user, 'tokobale');

        $this->actingAs($user)->get(route('hosting.show', $order))
            ->assertOk()
            ->assertSee('tokobale.mikhmonverse.my.id')
            ->assertSee('VPN Remote (gratis)')
            ->assertSee('mikhmon / 1234');

        $this->actingAs(User::factory()->create())->get(route('hosting.show', $order))->assertNotFound();
    }

    public function test_server_saya_menampilkan_tombol_kelola_untuk_mikhmon(): void
    {
        Bus::fake();
        $user = User::factory()->create();
        $order = $this->pesan($user);
        app(OrderActivator::class)->activate($order, 'diproses');

        $this->actingAs($user)->get(route('services.my-servers'))->assertOk()->assertSee(route('hosting.show', $order));
    }

    protected function pesananLamaTanpaVpn(User $user, string $sub = 'lovelove'): Order
    {
        $order = Order::create([
            'user_id' => $user->id, 'category' => 'hosting', 'service_name' => 'Mikhmon Online',
            'price' => 10000, 'price_label' => 'Rp 10.000 / bulan', 'status' => 'selesai',
        ]);
        $order->activateForOneMonth();
        $order->save();
        \App\Models\ServerInstance::create(['order_id' => $order->id, 'status' => 'active', 'mikhmon_subdomain' => $sub.'.mikhmonverse.my.id']);

        return $order;
    }

    public function test_buka_halaman_kelola_pesanan_lama_membuat_dan_mengaktifkan_vpn_otomatis(): void
    {
        $user = User::factory()->create();
        $order = $this->pesananLamaTanpaVpn($user);
        $this->assertSame(0, VpnAccount::where('order_id', $order->id)->count());

        $this->actingAs($user)->get(route('hosting.show', $order))->assertOk()->assertDontSee('Pesan VPN Remote');

        $vpn = VpnAccount::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('lovelove', $vpn->username);
        $this->assertSame('active', $vpn->status);
        $this->assertNotNull($vpn->ports()->first()->public_port);
    }

    public function test_perintah_vpn_bonus_mengisi_semua_pesanan_mikhmon_lama(): void
    {
        $a = $this->pesananLamaTanpaVpn(User::factory()->create(), 'tokoa1');
        $b = $this->pesananLamaTanpaVpn(User::factory()->create(), 'tokob2');

        $this->artisan('mikhmon:vpn-bonus')->assertSuccessful();
        $this->artisan('mikhmon:vpn-bonus')->assertSuccessful(); // diulang: tidak membuat dobel

        $this->assertSame(1, VpnAccount::where('order_id', $a->id)->count());
        $this->assertSame(1, VpnAccount::where('order_id', $b->id)->count());
    }

    public function test_pesanan_expired_tidak_mengaktifkan_vpn_bonus(): void
    {
        $user = User::factory()->create();
        $order = $this->pesananLamaTanpaVpn($user, 'tokolama');
        $order->update(['expired_at' => now()->subDay()]);

        $this->actingAs($user)->get(route('hosting.show', $order))->assertOk();

        $this->assertSame('pending', VpnAccount::where('order_id', $order->id)->firstOrFail()->status);
    }
}
