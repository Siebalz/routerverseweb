<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ServerInstance;
use App\Models\VpnAccount;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Pemesanan Mikhmon Online: pelanggan memilih subdomain dan sandi pembuka sendiri. */
class HostingController extends Controller
{
    /** Subdomain yang tidak boleh dipakai pelanggan. */
    public const RESERVED = [
        'www', 'mail', 'admin', 'api', 'app', 'portainer', 'traefik', 'panel', 'login', 'dashboard',
        'mikhmon', 'order', 'ftp', 'ns1', 'ns2', 'smtp', 'imap', 'pop', 'cpanel', 'webmail', 'vpn', 'support',
    ];

    public function create()
    {
        return view('hosting.create', [
            'domain' => config('provisioning.docker.base_domain'),
            'price' => (int) config('provisioning.docker.price'),
        ]);
    }

    /** Halaman Kelola satu pesanan Mikhmon Online: alamat, login, dan VPN bonusnya di satu tempat (hanya menampilkan data). */
    public function show(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id() && $order->category === 'hosting', 404);

        $instance = ServerInstance::where('order_id', $order->id)->first();
        $vpn = VpnAccount::with('ports')->where('order_id', $order->id)->first();

        $script = null;
        if ($vpn && $vpn->status !== 'pending') {
            try {
                $script = \App\Services\VpnProvisioner::make()->clientScript($vpn->server, $vpn->username, $vpn->password, (int) config('vpn.watchdog_seconds'));
            } catch (\Throwable) {
                $script = null; // server VPN belum siap: halaman tetap tampil tanpa script
            }
        }

        return view('hosting.show', [
            'order' => $order,
            'instance' => $instance,
            'vpn' => $vpn,
            'script' => $script,
            'wa' => config('services.whatsapp.number'),
        ]);
    }

    public function store(Request $request)
    {
        $domain = config('provisioning.docker.base_domain');

        $request->merge(['subdomain' => strtolower(trim((string) $request->input('subdomain')))]);

        $data = $request->validate([
            'subdomain' => [
                'required', 'string', 'regex:/^[a-z0-9]{4,24}$/',
                Rule::notIn(self::RESERVED),
                // Alamat yang sedang dipakai atau dipesan orang lain.
                fn ($attr, $value, $fail) => ServerInstance::where('mikhmon_subdomain', "{$value}.{$domain}")->exists()
                    ? $fail('Subdomain ini sudah dipakai. Coba yang lain.') : null,
            ],
            'password' => [config('provisioning.docker.gate') ? 'required' : 'nullable', 'string', 'regex:/^[A-Za-z0-9]{6,24}$/'],
        ], [
            'subdomain.regex' => 'Subdomain hanya huruf dan angka tanpa spasi, 4 sampai 24 karakter.',
            'subdomain.not_in' => 'Subdomain ini tidak boleh dipakai. Coba yang lain.',
            'password.regex' => 'Sandi hanya huruf dan angka tanpa spasi, 6 sampai 24 karakter.',
        ]);

        $price = (int) config('provisioning.docker.price');
        $host = "{$data['subdomain']}.{$domain}";

        try {
            $order = DB::transaction(function () use ($data, $price, $host) {
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'category' => 'hosting',
                    'service_name' => 'Mikhmon Online',
                    'price_label' => 'Rp '.number_format($price, 0, ',', '.').' / bulan',
                    'price' => $price,
                    'notes' => 'Subdomain: '.$host,
                    'status' => 'pending',
                ]);

                // Alamat langsung dipesan atas nama pesanan ini (indeks unik mencegah dua pelanggan memilih yang sama).
                ServerInstance::create([
                    'order_id' => $order->id,
                    'status' => 'pending',
                    'mikhmon_subdomain' => $host,
                    'web_user' => config('provisioning.docker.gate') ? \App\Services\DockerProvisioningService::WEB_USER : null,
                    'web_password' => config('provisioning.docker.gate') ? ($data['password'] ?? null) : null,
                ]);

                $this->createBundledVpn($order, $data['subdomain']);

                return $order;
            });
        } catch (QueryException) {
            return back()->withInput($request->except('password'))
                ->withErrors(['subdomain' => 'Subdomain ini baru saja dipesan orang lain. Coba yang lain.']);
        }

        return redirect()->route('services.my-orders')
            ->with('success', "Pesanan Mikhmon Online dibuat dengan alamat https://{$host}. Bayar dengan poin dari halaman ini, layanan aktif otomatis. VPN Remote untuk API (8728) ikut aktif gratis.")
            ->with('last_order_id', $order->id);
    }

    /**
     * Bonus: satu akun VPN dengan port API (8728), terikat ke pesanan Mikhmon ini. Akun baru aktif dan
     * tersinkron lewat OrderActivator::applyVpn saat pesanan dibayar, dan ikut diperpanjang bersama pesanan.
     * Dilewati bila server VPN untuk bonus belum disiapkan, supaya penjualan Mikhmon tidak tertahan.
     */
    protected function createBundledVpn(Order $order, string $subdomain): void
    {
        $serverKey = (string) config('vpn.bundle.server');
        $server = config("vpn.servers.{$serverKey}");
        if (! $server || empty($server['api']['host']) || empty($server['api']['user'])) {
            return;
        }

        $username = $subdomain;
        while (VpnAccount::where('username', $username)->exists()) {
            $username = substr($subdomain, 0, 20).random_int(1000, 9999);
        }

        $apiPort = (int) config('vpn.ports.api.port');
        $account = VpnAccount::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'server' => $serverKey,
            'plan' => 'mikhmon',
            'username' => $username,
            'password' => Str::password(12, symbols: false),
            'port_type' => 'api',
            'target_port' => $apiPort,
            'price' => 0,
            'status' => 'pending',
        ]);
        $account->ports()->create(['server' => $serverKey, 'name' => 'api', 'target_port' => $apiPort]);
    }
}
