<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ServerInstance;
use App\Models\VpnAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Bonus pemesan Mikhmon Online: satu akun VPN gratis (port API 8728) yang terikat ke pesanan Mikhmon.
 * Idempotent: aman dipanggil berulang untuk pesanan yang sama.
 */
class MikhmonVpnBonus
{
    /** Pesanan ini pesanan Mikhmon Online? */
    public static function isMikhmon(Order $order): bool
    {
        return $order->category === 'hosting' && str_contains(strtolower((string) $order->service_name), 'mikhmon');
    }

    /** Server VPN untuk bonus sudah diisi API-nya? */
    public function ready(): bool
    {
        $server = config('vpn.servers.'.config('vpn.bundle.server'));

        return ! empty($server['api']['host']) && ! empty($server['api']['user']);
    }

    /** Pastikan pesanan punya akun VPN bonus. Null bila server VPN belum siap. */
    public function ensure(Order $order, ?string $subdomain = null): ?VpnAccount
    {
        if ($existing = VpnAccount::where('order_id', $order->id)->first()) {
            return $existing;
        }
        if (! $this->ready()) {
            return null;
        }

        return DB::transaction(function () use ($order, $subdomain) {
            Order::whereKey($order->id)->lockForUpdate()->first(); // cegah dua permintaan membuat dobel
            if ($existing = VpnAccount::where('order_id', $order->id)->first()) {
                return $existing;
            }

            $serverKey = (string) config('vpn.bundle.server');
            $apiPort = (int) config('vpn.ports.api.port');
            $account = VpnAccount::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'server' => $serverKey,
                'plan' => 'mikhmon',
                'username' => $this->username($order, $subdomain),
                'password' => Str::password(12, symbols: false),
                'port_type' => 'api',
                'target_port' => $apiPort,
                'price' => 0,
                'status' => 'pending',
            ]);
            $account->ports()->create(['server' => $serverKey, 'name' => 'api', 'target_port' => $apiPort]);

            return $account;
        });
    }

    /**
     * Untuk pesanan yang sudah berjalan: buat VPN bila belum ada, lalu aktifkan bila pesanan aktif dan belum expired.
     */
    public function ensureAndApply(Order $order): ?VpnAccount
    {
        $vpn = $this->ensure($order);
        if (! $vpn) {
            return null;
        }

        $aktif = in_array($order->status, Order::ACTIVE_STATUSES, true) && ! ($order->expired_at && $order->expired_at->isPast());
        if ($aktif) {
            app(OrderActivator::class)->applyVpn($order);
            $vpn = $vpn->fresh();
        }

        return $vpn;
    }

    protected function username(Order $order, ?string $subdomain): string
    {
        if (! $subdomain) {
            $host = ServerInstance::where('order_id', $order->id)->value('mikhmon_subdomain');
            $subdomain = $host ? explode('.', $host)[0] : '';
        }
        $base = substr(preg_replace('/[^a-z0-9]/', '', strtolower($subdomain)), 0, 24);
        if (strlen($base) < 4) {
            $base = 'mikhmon'.$order->id;
        }

        $username = $base;
        while (VpnAccount::where('username', $username)->exists()) {
            $username = substr($base, 0, 20).random_int(1000, 9999);
        }

        return $username;
    }
}
