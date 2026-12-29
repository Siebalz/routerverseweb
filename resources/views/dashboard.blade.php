@extends('layouts.dashboard')

@section('title', 'Beranda')

@php
    $wa = config('services.whatsapp.number');
    $user = Auth::user();
    $namaDepan = explode(' ', trim($user->name))[0];

    // Hanya membaca data untuk ditampilkan. Tidak ada perubahan data di halaman ini.
    $mikhmon = $activeOrders->filter(fn ($o) => \App\Services\MikhmonVpnBonus::isMikhmon($o))->values();
    $instances = \App\Models\ServerInstance::whereIn('order_id', $mikhmon->pluck('id'))->get()->keyBy('order_id');
    $vpns = $user->vpnAccounts()->latest()->get();
    $vpnPending = $vpns->first(fn ($v) => $v->display_status === 'pending');
    $vpnActive = $vpns->first(fn ($v) => $v->display_status === 'active');
    $menunggu = $latestOrder && $latestOrder->status === 'pending';
    $perluPerhatian = $menunggu || $vpns->contains(fn ($v) => $v->display_status === 'expired') || $mikhmon->contains(fn ($o) => ($instances[$o->id]->status ?? null) === 'failed');
    $kelolaOrder = $mikhmon->first();
@endphp

@section('content')
<div class="pg-head">
    <div>
        <h1>Halo, {{ $namaDepan }}</h1>
        <p>Ini ringkasan layanan Anda hari ini.</p>
    </div>
</div>

@if ($perluPerhatian)
    <div class="status-band is-warn" role="status">
        <span class="dot" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 8v5M12 17h.01"/></svg></span>
        <div>
            <strong>Ada yang perlu dicek</strong>
            <p>{{ $menunggu ? 'Pesanan terakhir menunggu konfirmasi atau pembayaran.' : 'Satu layanan butuh perhatian. Buka kartunya di bawah.' }}</p>
        </div>
    </div>
@elseif ($activeOrders->isNotEmpty() || $vpns->isNotEmpty())
    <div class="status-band" role="status">
        <span class="dot" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
        <div>
            <strong>Semua layanan berjalan normal</strong>
            <p>Tidak ada pesanan yang menunggu dan tidak ada layanan bermasalah.</p>
        </div>
    </div>
@endif

<section class="next-step" aria-label="Langkah berikutnya">
    <div>
        <span class="eyebrow">Langkah berikutnya</span>
        @if ($menunggu)
            <h2>Selesaikan pesanan {{ $latestOrder->service_name }}</h2>
            <p>Bayar dengan poin atau tunggu konfirmasi admin. Layanan aktif otomatis setelah lunas.</p>
        @elseif ($vpnPending && $kelolaOrder)
            <h2>Sambungkan router MikroTik ke VPN</h2>
            <p>Tempel skrip ke terminal router, lalu Mikhmon bisa membaca router lewat API.</p>
        @elseif ($activeOrders->isEmpty() && $vpns->isEmpty())
            <h2>Pesan layanan pertama Anda</h2>
            <p>Pilih hosting Mikhmon, VPN Remote, atau setting jaringan.</p>
        @else
            <h2>Semua sudah siap dipakai</h2>
            <p>Buka kartu layanan di bawah untuk mengelola atau menyalin alamatnya.</p>
        @endif
    </div>
    @if ($menunggu)
        <a class="btn btn-primary" href="{{ route('services.my-orders') }}">Lihat pesanan</a>
    @elseif ($vpnPending && $kelolaOrder)
        <a class="btn btn-primary" href="{{ route('hosting.show', $kelolaOrder) }}">Lihat panduan</a>
    @elseif ($activeOrders->isEmpty() && $vpns->isEmpty())
        <a class="btn btn-primary" href="{{ route('services.index') }}">Pesan layanan</a>
    @endif
</section>

<div class="cards">
    {{-- Hosting Mikhmon --}}
    <article class="card" aria-labelledby="k-hosting">
        <div class="card-head">
            <h2 id="k-hosting">Hosting Mikhmon</h2>
            @if ($mikhmon->isNotEmpty())
                <span class="order-badge-done">{{ $mikhmon->count() }} aktif</span>
            @else
                <span class="order-badge-cancel">Belum ada</span>
            @endif
        </div>
        @forelse ($mikhmon->take(2) as $o)
            @php $inst = $instances[$o->id] ?? null; @endphp
            <div class="copy-row">
                <span>{{ $inst?->mikhmon_subdomain ?: 'Sedang disiapkan' }}</span>
                <a class="btn btn-line btn-sm" href="{{ route('hosting.show', $o) }}">Kelola<span class="sr-only"> {{ $inst?->mikhmon_subdomain }}</span></a>
            </div>
        @empty
            <p class="note">Mikhmon siap pakai di alamat sendiri, sudah termasuk VPN API gratis.</p>
        @endforelse
        @if ($mikhmon->isNotEmpty() && $mikhmon->first()->expired_at)
            <p class="note">Jatuh tempo terdekat: {{ $mikhmon->sortBy('expired_at')->first()->expired_at->format('d M Y') }}</p>
        @endif
        @if ($mikhmon->isNotEmpty())
            <a class="btn btn-primary" href="{{ route('services.my-servers') }}">Lihat semua hosting</a>
        @else
            <a class="btn btn-primary" href="{{ route('hosting.create') }}">Pesan Mikhmon Online</a>
        @endif
    </article>

    {{-- VPN Remote --}}
    <article class="card" aria-labelledby="k-vpn">
        <div class="card-head">
            <h2 id="k-vpn">VPN Remote</h2>
            @if ($vpns->isEmpty())
                <span class="order-badge-cancel">Belum ada</span>
            @elseif ($vpnPending)
                <span class="order-badge-pending">Menunggu router</span>
            @elseif ($vpnActive)
                <span class="order-badge-done">Aktif</span>
            @else
                <span class="order-badge-expired">Expired</span>
            @endif
        </div>
        @if ($vpns->isEmpty())
            <p class="note">Akses router dari mana saja lewat IP publik dan port yang Anda pilih.</p>
            <a class="btn btn-primary" href="{{ route('vpn.create') }}">Pesan VPN Remote</a>
        @else
            @php $v = $vpnPending ?? $vpnActive ?? $vpns->first(); @endphp
            <p class="note">{{ $v->plan_name }}@if ($v->expired_at), sampai {{ $v->expired_at->format('d M Y') }}@endif</p>
            @if ($vpnPending)
                <p class="note">Router belum tersambung. Pasang skrip dulu dari halaman layanan.</p>
            @endif
            <a class="btn btn-primary" href="{{ route('vpn.show', $v) }}">{{ $vpnPending ? 'Salin skrip router' : 'Kelola VPN' }}</a>
        @endif
    </article>

    {{-- Poin --}}
    <article class="card" aria-labelledby="k-poin">
        <div class="card-head">
            <h2 id="k-poin">Poin</h2>
            <span class="note">Saldo Anda</span>
        </div>
        <p class="big">Rp {{ number_format((int) $user->points, 0, ',', '.') }}</p>
        <p class="note">Dipakai untuk bayar Mikhmon Online dan VPN Remote.</p>
        <a class="btn btn-line" href="{{ route('points.index') }}">Top up poin</a>
    </article>

    {{-- Pesanan --}}
    <article class="card" aria-labelledby="k-pesanan">
        <div class="card-head">
            <h2 id="k-pesanan">Pesanan</h2>
            @if ($latestOrder)
                <span class="{{ $latestOrder->status_badge_class }}">{{ $latestOrder->status_label }}</span>
            @else
                <span class="order-badge-cancel">Kosong</span>
            @endif
        </div>
        @if ($latestOrder)
            <p><strong>{{ $latestOrder->service_name }}</strong></p>
            <p class="note">Pesanan terakhir Anda.</p>
        @else
            <p class="note">Belum ada pesanan. Pesanan Anda muncul di sini.</p>
        @endif
        <a class="btn btn-line" href="{{ route('services.my-orders') }}">Lihat semua pesanan</a>
    </article>
</div>
@endsection
