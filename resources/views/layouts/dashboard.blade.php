@php
    $u = Auth::user();
    $hostingCount = $u->orders()->whereIn('status', \App\Models\Order::ACTIVE_STATUSES)->where('category', 'hosting')->count();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Routerverse</title>
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#3B46F2">
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.png') }}">
    <link rel="preload" href="{{ asset('font/Poppins-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('rv.css') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <script>try{var t=localStorage.getItem('rv-theme');if(t!=='light'&&t!=='dark'){t=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}document.documentElement.setAttribute('data-theme',t);}catch(e){}</script>
    @stack('head')
</head>
<body class="app-body">
<a class="skip" href="#isi">Lewati ke konten</a>

<div class="app">
    <aside class="side" id="site-nav" aria-label="Menu dashboard">
        <a class="brand side-brand" href="{{ route('welcome') }}">
            <img src="{{ asset('image/logo_sm.png') }}" width="40" height="25" alt="">
            Routerverse
        </a>
        <nav aria-label="Navigasi dashboard">
            <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('services.my-servers') }}" @if(request()->routeIs('services.my-servers', 'hosting.*')) aria-current="page" @endif>Hosting @if($hostingCount > 0)<span class="count">{{ $hostingCount }}</span>@endif</a>
            <a href="{{ route('vpn.index') }}" @if(request()->routeIs('vpn.*')) aria-current="page" @endif>VPN Remote</a>
            <a href="{{ route('points.index') }}" @if(request()->routeIs('points.*')) aria-current="page" @endif>Poin <span class="pts">Rp {{ number_format((int) $u->points, 0, ',', '.') }}</span></a>
            <a href="{{ route('services.my-orders') }}" @if(request()->routeIs('services.my-orders')) aria-current="page" @endif>Pesanan</a>
            <a href="https://wa.me/{{ config('services.whatsapp.number') }}" target="_blank" rel="noopener">Bantuan</a>

            <p class="nav-title">Lainnya</p>
            <a class="nav-minor" href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Template Voucher</a>
            <a class="nav-minor" href="{{ route('security.index') }}" @if(request()->routeIs('security.*')) aria-current="page" @endif>Keamanan Akun</a>

            @if ($u->isAdmin())
                <p class="nav-title">Admin</p>
                <a href="{{ route('services.admin') }}" @if(request()->routeIs('services.admin')) aria-current="page" @endif>Kelola Pesanan</a>
                <a href="{{ route('settings.payment.edit') }}" @if(request()->routeIs('settings.payment.edit')) aria-current="page" @endif>Setting Pembayaran</a>
            @endif
        </nav>
        <div class="side-foot">
            <p><strong>{{ $u->name }}</strong>{{ $u->isAdmin() ? 'Admin' : $u->email }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-line btn-block">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="app-col" style="min-width:0">
        <header class="app-top">
            <a class="brand" href="{{ route('welcome') }}">
                <img src="{{ asset('image/logo_sm.png') }}" width="40" height="25" alt="">
                Routerverse
            </a>
            <div class="top-actions">
                <a class="btn btn-primary btn-sm" href="{{ route('services.index') }}">Pesan layanan</a>
                <button type="button" class="theme-btn" id="theme-btn" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
                    <svg class="i-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="i-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
                <button id="menu-btn" class="menu-btn" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
            </div>
        </header>

        <main id="isi" class="app-content">
            @if (session('success')) <p class="notice notice-ok" role="status" style="margin:0 0 20px">{{ session('success') }}</p> @endif
            @if (session('error'))   <p class="notice notice-bad" role="alert" style="margin:0 0 20px">{{ session('error') }}</p> @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('dialogs')
<script src="{{ asset('rv.js') }}" defer></script>
<script src="{{ asset('app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
