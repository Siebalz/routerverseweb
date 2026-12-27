<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\MikhmonVpnBonus;
use Illuminate\Console\Command;

class MikhmonVpnBonusCommand extends Command
{
    protected $signature = 'mikhmon:vpn-bonus';

    protected $description = 'Beri VPN gratis (API 8728) ke semua pesanan Mikhmon Online yang belum punya, dan aktifkan bila pesanannya aktif';

    public function handle(MikhmonVpnBonus $bonus): int
    {
        if (! $bonus->ready()) {
            $this->error('Server VPN untuk bonus belum siap. Isi VPN_API_HOST_*, VPN_API_USER_* (dan VPN_BUNDLE_SERVER) di .env, lalu config:clear.');

            return self::FAILURE;
        }

        $dibuat = 0;
        Order::where('category', 'hosting')->where('service_name', 'like', '%ikhmon%')->each(function (Order $o) use ($bonus, &$dibuat) {
            if (! \App\Models\ServerInstance::where('order_id', $o->id)->exists()) {
                return;
            }
            $ada = \App\Models\VpnAccount::where('order_id', $o->id)->exists();
            $vpn = $bonus->ensureAndApply($o);
            if ($vpn && ! $ada) {
                $dibuat++;
                $this->line("Pesanan #{$o->id}: VPN {$vpn->username} dibuat ({$vpn->fresh()->status})".($vpn->fresh()->sync_error ? ' - sinkron gagal: '.$vpn->fresh()->sync_error : ''));
            }
        });
        $this->info("Selesai. VPN baru: {$dibuat}.");

        return self::SUCCESS;
    }
}
