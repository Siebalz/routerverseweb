@extends('layouts.dashboard')

@section('title', 'Kelola Mikhmon Online')

@php
    $host = $instance?->mikhmon_subdomain;
    $sisa = $order->days_until_expired;
    $label = [
        'pending' => ['Menunggu pembayaran', 'order-badge-pending'],
        'provisioning' => ['Sedang disiapkan', 'order-badge-pending'],
        'active' => ['Aktif', 'order-badge-done'],
        'suspended' => ['Dinonaktifkan, masa aktif habis', 'order-badge-expired'],
        'failed' => ['Gagal disiapkan', 'order-badge-expired'],
        'terminated' => ['Dihentikan', 'order-badge-expired'],
    ][$instance?->status ?? 'pending'] ?? ['Menunggu', 'order-badge-pending'];
    $vpnPort = $vpn?->ports->first();
@endphp

@section('content')
<nav class="crumbs" aria-label="Jejak halaman"><a href="{{ route('services.my-servers') }}">Server Saya</a> <span aria-hidden="true">/</span> <span aria-current="page">Kelola Mikhmon Online</span></nav>

<div class="pg-head">
    <div>
        <h1>Mikhmon Online</h1>
        <p>{{ $host ?: 'Alamat dibagikan setelah pesanan dibayar' }}</p>
    </div>
    <span class="{{ $label[1] }}">{{ $label[0] }}</span>
</div>

@if ($errors->any())
    <div class="notice notice-bad" role="alert" style="margin:0 0 20px">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

@if (! $instance || $instance->status === 'pending')
    <p class="callout" style="margin-bottom:20px"><strong>Menunggu pembayaran.</strong> Bayar dengan poin di <a href="{{ route('services.my-orders') }}">Pesanan Saya</a>. Mikhmon dan VPN aktif otomatis setelah lunas.</p>
@elseif ($instance->status === 'provisioning')
    <p class="callout" style="margin-bottom:20px"><strong>Sedang disiapkan.</strong> Biasanya selesai dalam satu sampai dua menit. Muat ulang halaman ini nanti.</p>
@elseif ($instance->status === 'suspended')
    <p class="callout" style="margin-bottom:20px"><strong>Masa aktif habis.</strong> Mikhmon dan VPN dinonaktifkan. Data Anda tetap tersimpan dan menyala lagi setelah diperpanjang.</p>
@elseif ($instance->status === 'failed')
    <div class="notice notice-bad" role="alert" style="margin:0 0 20px">Mikhmon belum berhasil disiapkan. <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo, Mikhmon Online pesanan #'.$order->id.' belum aktif.') }}">Hubungi admin</a>.</div>
@endif
@if ($vpn?->sync_error)
    <div class="notice notice-bad" role="alert" style="margin:0 0 20px">VPN belum bisa diterapkan ke server. Sistem mencoba lagi otomatis. Kalau tetap begini, <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo, VPN '.$vpn->username.' belum tersinkron.') }}">hubungi admin</a>.</div>
@endif

<div class="dash">
    <div style="display:grid;gap:20px;align-content:start">
        <section class="block" aria-labelledby="mk">
            <h2 id="mk">Mikhmon</h2>
            <dl class="kv" style="margin-top:12px">
                <div>
                    <dt>Alamat</dt>
                    <dd>
                        @if ($host)
                            <div class="addr-row"><code class="addr" id="mk-url">https://{{ $host }}</code>
                            <button type="button" class="btn btn-line btn-sm" data-copy-text="mk-url">Salin</button></div>
                        @else - @endif
                    </dd>
                </div>
                <div><dt>Login Mikhmon</dt><dd>mikhmon / 1234</dd></div>
                @if ($instance?->web_password)
                    <div><dt>Login pembuka</dt><dd>{{ $instance->web_user }} / <span style="user-select:all">{{ $instance->web_password }}</span></dd></div>
                @endif
                <div>
                    <dt>Berlaku sampai</dt>
                    <dd class="{{ $sisa !== null && $sisa >= 0 && $sisa <= 5 ? 'warn' : '' }}">
                        @if ($order->expired_at){{ $order->expired_at->format('d M Y') }}@if ($sisa !== null && $sisa >= 0), {{ $sisa }} hari lagi @endif @else - @endif
                    </dd>
                </div>
                <div><dt>Harga perpanjangan</dt><dd>Rp {{ number_format($order->price, 0, ',', '.') }} / bulan</dd></div>
            </dl>
            <p style="margin-top:12px;font-size:0.9375rem">Login bawaan Mikhmon adalah <strong>mikhmon / 1234</strong>. Segera ganti di menu Admin, karena alamat Mikhmon bisa dibuka siapa saja.</p>
            <div class="btn-bar" style="margin-top:16px">
                @if ($host && $instance->status === 'active')
                    <a class="btn btn-primary" href="https://{{ $host }}" target="_blank" rel="noopener">Buka Mikhmon<span class="sr-only"> (tab baru)</span></a>
                @endif
                <a class="btn btn-line" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo Routerverse, saya mau '.($instance?->status === 'suspended' ? 'memperpanjang' : 'bertanya soal').' Mikhmon Online pesanan #'.$order->id.'.') }}" target="_blank" rel="noopener">{{ $instance?->status === 'suspended' ? 'Perpanjang via WhatsApp' : 'Tanya Admin' }}</a>
            </div>
        </section>

        <section class="block" aria-labelledby="vp">
            <h2 id="vp">VPN Remote (gratis)</h2>
            @if ($vpn)
                <dl class="kv" style="margin-top:12px">
                    <div><dt>Server</dt><dd>{{ $vpn->server_name }}, {{ $vpn->host }}</dd></div>
                    <div><dt>IP VPN</dt><dd>{{ $vpn->vpn_ip ?: 'Dibagikan saat akun aktif' }}</dd></div>
                    <div>
                        <dt>Alamat API (port 8728)</dt>
                        <dd>
                            @if ($vpnPort?->address)
                                <div class="addr-row"><code class="addr" id="vpn-api">{{ $vpnPort->address }}</code>
                                <button type="button" class="btn btn-line btn-sm" data-copy-text="vpn-api">Salin</button></div>
                            @else Muncul setelah akun aktif @endif
                        </dd>
                    </div>
                    <div><dt>Username VPN</dt><dd>{{ $vpn->username }}</dd></div>
                    <div><dt>Status</dt><dd><span class="{{ $vpn->status_badge_class }}">{{ $vpn->status_label }}</span></dd></div>
                </dl>
                <p class="field-hint" style="margin-top:10px">Bonus Mikhmon Online: gratis dan ikut masa aktif Mikhmon.</p>
            @else
                <p style="margin-top:10px;color:var(--text-2)">VPN gratis untuk pesanan ini belum bisa disiapkan sekarang karena server VPN belum siap. Hubungi admin, VPN-nya akan diaktifkan tanpa biaya.</p>
                <div class="btn-bar" style="margin-top:12px"><a class="btn btn-line" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo, mohon aktifkan VPN gratis untuk Mikhmon Online pesanan #'.$order->id.'.') }}" target="_blank" rel="noopener">Hubungi Admin</a></div>
            @endif
        </section>
    </div>

    <div style="display:grid;gap:20px;align-content:start">
        <section class="block" aria-labelledby="cara">
            <h2 id="cara">Hubungkan Mikhmon ke router</h2>
            <ol class="steps-list" style="margin:12px 0 0;padding-left:1.25rem;display:grid;gap:10px">
                <li>Buka Terminal di MikroTik Anda (Winbox, menu New Terminal), tempel <strong>script L2TP</strong> di bawah, lalu Enter.</li>
                <li>Aktifkan API di router: <code>/ip service set api disabled=no</code>. Port bawaannya 8728.</li>
                <li>Buka Mikhmon, masuk dengan <strong>mikhmon / 1234</strong>, lalu ganti sandi di menu Admin.</li>
                <li>Tambah router di Mikhmon. Isi <strong>IP MikroTik</strong> dengan IP VPN{{ $vpn?->vpn_ip ? ' ('.$vpn->vpn_ip.')' : '' }}, lalu user dan sandi router Anda. Port API 8728.</li>
            </ol>
        </section>

        @if ($vpn)
            <section class="block" aria-labelledby="kv">
                <h2 id="kv">Kelola VPN</h2>
                @if ($vpnPort)
                    <form class="row-form" method="POST" action="{{ route('vpn.port', [$vpn, $vpnPort]) }}" style="margin-top:12px">
                        @csrf @method('PATCH')
                        <label for="tp-api" class="sub" style="width:100%">Port API di router Anda</label>
                        <input class="input" style="flex:0 0 6.5rem" type="number" id="tp-api" name="target_port" min="1" max="65535" inputmode="numeric" value="{{ $vpnPort->target_port }}" required>
                        <button class="btn btn-line btn-sm" type="submit" data-busy="Menyimpan...">Simpan</button>
                    </form>
                    <p class="field-hint" style="margin-top:8px">Ubah hanya kalau port API di router sudah Anda ganti dari 8728.</p>
                @endif
                <form method="POST" action="{{ route('vpn.password', $vpn) }}" style="margin-top:16px">
                    @csrf @method('PATCH')
                    <div class="field">
                        <label for="new-password">Password VPN baru</label>
                        <div class="pw">
                            <input class="input" type="password" id="new-password" name="password" required minlength="6" maxlength="24" pattern="[A-Za-z0-9]{6,24}" autocomplete="new-password" aria-describedby="pw-hint">
                            <button type="button" class="btn btn-line btn-sm" data-toggle-pw="new-password" aria-pressed="false">Tampilkan</button>
                        </div>
                        <p class="field-hint" id="pw-hint">Huruf dan angka, 6 sampai 24 karakter. Setelah diganti, tempel ulang script di router Anda.</p>
                    </div>
                    <button class="btn btn-primary" type="submit" data-busy="Menyimpan...">Simpan Password</button>
                </form>
            </section>
        @endif
    </div>
</div>

@if ($script)
<section class="block" aria-labelledby="scr" style="margin-top:20px">
    <h2 id="scr">Script L2TP untuk router Anda</h2>
    <p style="margin-top:8px;color:var(--text-2)">Script sudah memuat watchdog yang menyambung ulang tunnel otomatis.</p>
    <pre class="script" id="vpn-script" tabindex="0">{{ $script }}</pre>
    <div class="btn-bar"><button type="button" class="btn btn-line" data-copy-text="vpn-script">Salin</button></div>
</section>
@endif
@endsection
