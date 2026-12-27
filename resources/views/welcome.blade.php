@extends('layouts.site')

@section('title', 'Routerverse | Setting Jaringan dan Remote Server')

@php
    $wa = config('services.whatsapp.number');
    $waLink = fn (string $text) => 'https://wa.me/'.$wa.'?text='.rawurlencode($text);
    // Pemesanan dan pembayaran dilakukan di dashboard pelanggan (poin, top up lewat Duitku).
    $pesanUrl   = auth()->check() ? route('services.index') : route('register');
    $pesanLabel = auth()->check() ? 'Pesan di Dashboard' : 'Daftar dan Pesan';
    $hostingUrl = auth()->check() ? route('hosting.create') : route('register');

    $layanan = [
        ['Load Balance',  'Bagi beban ISP otomatis agar koneksi tetap stabil saat trafik tinggi.', 50000],
        ['PPPoE Server',  'Setup PPPoE untuk manajemen pelanggan bulanan dengan limit per user.', 50000],
        ['Hotspot',       'Konfigurasi hotspot voucher dengan halaman login custom dan integrasi Mikhmon.', 50000],
        ['Pisah Trafik',  'Pisah trafik game, streaming, dan browsing agar bandwidth terpakai efisien.', 50000],
    ];

    $merek = [
        ['Mikrotik','mikrotik.png',360,360], ['Ubiquiti','ubiquiti.png',360,360], ['Ruijie','ruijie.png',320,320],
        ['Cisco','cisco.png',360,190],       ['Aruba','aruba.png',360,360],       ['Huawei','huawei.png',354,360],
        ['C-Data','cdata.png',360,360],      ['Fortinet','fortinet.png',360,240], ['HSGQ','hsgq.png',360,270],
        ['Juniper','juniper.png',360,240],   ['VSOL','vsol.png',360,215],         ['ZTE','zte.png',360,129],
    ];

    // Harga paket: ubah di sini. Semua tombol paket mengarah ke dashboard pelanggan.
    $remote = [
        ['1 Port', 'Satu port tujuan sesuai kebutuhan', config('vpn.plans.port1.price'), ['Pilih satu: Winbox, API, atau port custom', 'Kelola port dan password dari dashboard', 'Script L2TP dengan watchdog siap tempel', 'Aktif otomatis setelah dibayar dengan poin']],
        ['4 Port', 'Satu paket untuk semua akses router', config('vpn.plans.port4.price'), ['Winbox, API, WebFig, dan HTTPS sekaligus', 'Port publik berurutan, mudah diingat', 'Script L2TP dengan watchdog siap tempel', 'Aktif otomatis setelah dibayar dengan poin']],
    ];

    $domainHosting = config('provisioning.docker.base_domain');
    $hosting = [
        ['Mikhmon Online', 'mikhmonwhite.PNG', 183, 193, config('provisioning.docker.price'), ['Pilih alamat sendiri: nama.'.$domainHosting, 'Kelola hotspot dan voucher dari mana saja', 'VPN Remote gratis untuk API port 8728', 'Aktif otomatis setelah dibayar dengan poin']],
    ];

    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
@endphp

@section('nofab', '1')
@section('content')

{{-- 1. HERO: judul besar di kiri, daftar "Yang baru" di kanan --}}
<section class="hero" aria-labelledby="judul-hero">
    <x-arcs class="hero-arcs" />
    <div class="container hero-grid">
        <div>
            <h1 id="judul-hero">Setting jaringan dan remote server untuk RT/RW Net</h1>
            <p class="hero-lead">Kami mengerjakan konfigurasi MikroTik dari jarak jauh: load balance, PPPoE, hotspot, dan VPN. Cocok untuk RT/RW Net, warnet, dan kantor kecil. Anda pilih layanan, kami kerjakan tanpa perlu datang ke lokasi.</p>
            <div class="hero-actions">
                @auth
                    <a class="btn btn-primary" href="{{ route('services.index') }}">Pesan Layanan</a>
                @else
                    <a class="btn btn-primary" href="{{ route('register') }}">Daftar dan Pesan</a>
                @endauth
                <a class="btn btn-line" href="#topologi">Lihat Topologi</a>
                <a class="btn btn-line" href="{{ $waLink('Halo Routerverse, saya mau konsultasi setting jaringan.') }}" target="_blank" rel="noopener">Chat Admin di WhatsApp</a>
            </div>
            <p class="hero-note">Dayeuhkolot, Kab. Bandung. Semua pekerjaan dilakukan secara remote.</p>
        </div>
        <aside class="news" aria-labelledby="judul-baru">
            <p class="news-title" id="judul-baru">Yang baru</p>
            <ul>
                <li><a href="#hosting">Mikhmon Online dengan alamat sendiri<small>Pilih subdomain, aktif setelah dibayar</small></a></li>
                <li><a href="#remote-server">Remote Server 1 dan 4 port<small>Mulai {{ $rp(config('vpn.plans.port1.price')) }} per bulan</small></a></li>
                <li><a href="#topologi">Peta topologi VPN dan hotspot<small>Susunan yang kami pasang di jaringan Anda</small></a></li>
            </ul>
        </aside>
    </div>
</section>

{{-- 2. PETA TOPOLOGI: satu-satunya blok lavender, titik fokus beranda --}}
<section id="topologi" class="sec" style="padding-top:0" aria-labelledby="judul-topologi">
    <div class="container">
        <div class="lav">
            <div class="lav-head">
                <x-arcs />
                <h2 id="judul-topologi">Lihat jalurnya sebelum dipasang</h2>
                <p>Dua susunan yang kami kerjakan: VPN untuk mengelola router dari jauh, dan hotspot dengan PPPoE di jaringan FTTH.</p>
            </div>
            <x-topology />
        </div>
    </div>
</section>

{{-- 3. SETTING JARINGAN: judul menempel di kiri, layanan berbaris di kanan --}}
<section id="setting-jaringan" class="sec" aria-labelledby="judul-setting">
    <div class="container split">
        <div class="split-head">
            <div class="sec-head">
                <x-arcs />
                <h2 id="judul-setting">Setting jaringan yang kami kerjakan</h2>
                <p>Dari rumahan, RT/RW Net, sampai kantor. Ceritakan kondisi jaringan Anda, kami tentukan konfigurasinya.</p>
            </div>
            <a class="btn btn-primary" href="{{ $waLink('Halo Routerverse, saya mau tanya setting jaringan.') }}" target="_blank" rel="noopener">Tanya Setting Jaringan</a>
        </div>
        <ul class="rows">
            @foreach ($layanan as [$judul, $isi, $mulai])
                <li>
                    <h3>{{ $judul }}</h3>
                    <p>{{ $isi }}</p>
                    <p class="price price-amber" style="justify-self:start">Mulai {{ $rp($mulai) }} <small>sekali setting</small></p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 4. PERANGKAT: logo statis, tanpa marquee --}}
<section id="perangkat-jaringan" class="sec sec-alt" aria-labelledby="judul-perangkat">
    <div class="container">
        <div class="sec-head">
            <h2 id="judul-perangkat">Merek perangkat yang bisa kami tangani</h2>
            <p>Router, access point, switch, firewall, dan OLT. Merek Anda tidak ada di daftar? Tanyakan lewat WhatsApp.</p>
        </div>
        <ul class="brands">
            @foreach ($merek as [$nama, $file, $w, $h])
                <li><img src="{{ asset('image/brands/'.$file) }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $nama }}" loading="lazy"></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 5. REMOTE SERVER: harga dalam baris, bukan tiga kartu --}}
<section id="remote-server" class="sec" aria-labelledby="judul-remote">
    <div class="container">
        <div class="sec-head">
            <x-arcs />
            <h2 id="judul-remote">Paket Remote Server</h2>
            <p>Pilih paket sesuai jumlah port dan fitur yang Anda butuhkan. Pesan dari dashboard pelanggan.</p>
        </div>
        <ul class="plans">
            @foreach ($remote as [$nama, $ket, $harga, $fitur])
                <li>
                    <div class="plan-name">
                        <h3>{{ $nama }}</h3>
                        <p>{{ $ket }}</p>
                    </div>
                    <p class="price {{ $harga > 0 ? 'price-amber' : '' }}" style="justify-self:start">{{ $rp($harga) }} <small>/ bulan</small></p>
                    <ul class="ticks">
                        @foreach ($fitur as $f) <li>{{ $f }}</li> @endforeach
                    </ul>
                    <a class="btn btn-primary" href="{{ $pesanUrl }}">{{ $pesanLabel }}</a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 6. HOSTING --}}
<section id="hosting" class="sec sec-alt" aria-labelledby="judul-hosting">
    <div class="container">
        <div class="sec-head">
            <x-arcs />
            <h2 id="judul-hosting">Paket Hosting</h2>
            <p>Mikhmon untuk mengelola hotspot dan voucher, sudah terpasang dan siap dipakai. Pesan dari dashboard pelanggan.</p>
        </div>
        <div class="panels">
            @foreach ($hosting as [$nama, $logo, $w, $h, $harga, $fitur])
                <article class="panel">
                    <div class="panel-top">
                        <span class="panel-logo"><img src="{{ asset('image/'.$logo) }}" width="{{ $w }}" height="{{ $h }}" alt="" loading="lazy"></span>
                        <div>
                            <h3>{{ $nama }}</h3>
                            <p class="price price-amber" style="display:inline-block;margin-top:4px">{{ $rp($harga) }} <small>/ bulan</small></p>
                        </div>
                    </div>
                    <ul class="ticks">
                        @foreach ($fitur as $f) <li>{{ $f }}</li> @endforeach
                    </ul>
                    <a class="btn btn-primary" href="{{ $hostingUrl }}">{{ auth()->check() ? 'Order Mikhmon Online' : 'Daftar dan Pesan' }}</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. TEMPLATE VOUCHER: data dari database, dengan keadaan kosong --}}
<section id="produk-kami" class="sec" aria-labelledby="judul-produk">
    <div class="container">
        <div class="sec-head">
            <x-arcs />
            <h2 id="judul-produk">Template voucher hotspot</h2>
            <p>Desain voucher siap pakai. Logo dan harga bisa disesuaikan.</p>
        </div>
        @if ($produkUnggulan->isEmpty())
            <div class="empty">
                <h3>Belum ada template</h3>
                <p>Template baru sedang disiapkan. Butuh desain voucher sekarang? Kirim permintaan lewat WhatsApp.</p>
                <a class="btn btn-primary" href="{{ $waLink('Halo Routerverse, saya mau pesan desain voucher hotspot.') }}" target="_blank" rel="noopener">Pesan Desain Voucher</a>
            </div>
        @else
            <ul class="tiles">
                @foreach ($produkUnggulan as $p)
                    <li class="tile">
                        <a class="tile-link" href="{{ route('products.show', $p) }}">
                            <div class="tile-img">
                                @if ($p->cover_image)
                                    <img src="{{ asset('storage/'.$p->cover_image) }}" width="400" height="400" alt="{{ $p->name }}" loading="lazy">
                                @else
                                    <span>Belum ada gambar</span>
                                @endif
                            </div>
                            <div class="tile-body">
                                <span class="tile-cat">{{ $p->category ?? 'Voucher Hotspot' }}</span>
                                <span class="tile-name">{{ $p->name }}</span>
                                <span class="tile-price">{{ $rp($p->price) }}</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p style="margin-top:28px"><a class="btn btn-line" href="{{ route('products.index') }}">Lihat Semua Template</a></p>
        @endif
    </div>
</section>

{{-- 8. CARA PESAN --}}
<section id="cara-pesan" class="sec sec-alt" aria-labelledby="judul-pesan">
    <div class="container split">
        <div class="split-head">
            <div class="sec-head">
                <x-arcs />
                <h2 id="judul-pesan">Cara memesan dan membayar</h2>
                <p>Semua dilakukan dari HP atau laptop. Anda tidak perlu datang ke lokasi kami.</p>
            </div>
            <div class="hero-actions" style="margin-top:0">
                @auth
                    <a class="btn btn-primary" href="{{ route('services.index') }}">Buka Layanan dan Paket</a>
                @else
                    <a class="btn btn-primary" href="{{ route('register') }}">Daftar dan Pesan</a>
                @endauth
                <a class="btn btn-line" href="{{ $waLink('Halo Routerverse, saya mau pesan layanan jaringan. Bisa dibantu?') }}" target="_blank" rel="noopener">Tanya via WhatsApp</a>
            </div>
        </div>
        <ol class="rows steps">
            <li><h3>Pilih layanan</h3><p>Pilih setting jaringan, remote server, atau hosting. Bingung memilih? Tanya admin lewat WhatsApp dulu.</p></li>
            <li><h3>Daftar dan isi poin</h3><p>Buat akun, verifikasi email, lalu isi saldo poin lewat menu Poin. Top up diproses lewat Duitku.</p></li>
            <li><h3>Order dan bayar dengan poin</h3><p>Buka Layanan dan Paket, pilih layanan, lalu bayar dengan poin. Remote Server dan Mikhmon Online aktif otomatis setelah dibayar.</p></li>
            <li><h3>Setting jaringan dikerjakan dari jarak jauh</h3><p>Untuk setting jaringan, admin menghubungi Anda lewat WhatsApp untuk detail pekerjaannya, lalu kami kerjakan secara remote.</p></li>
        </ol>
    </div>
</section>

{{-- 9. KONTAK --}}
<section id="kontak" class="sec" aria-labelledby="judul-kontak">
    <div class="container split">
        <div class="split-head">
            <div class="sec-head">
                <x-arcs />
                <h2 id="judul-kontak">Hubungi kami</h2>
                <p>Tanya layanan, konsultasi setting jaringan, atau minta bantuan teknis.</p>
            </div>
            <a class="btn btn-primary" href="{{ $waLink('Halo Routerverse, saya mau konsultasi.') }}" target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
        </div>
        <ul class="rows contact">
            <li><span class="label">WhatsApp</span><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">+62 851-7384-4715</a></li>
            <li><span class="label">Instagram</span><a href="https://instagram.com/routerverse.id" target="_blank" rel="noopener">@routerverse.id</a></li>
            <li><span class="label">Email</span><a href="mailto:{{ config('services.business.email') }}">{{ config('services.business.email') }}</a></li>
            <li><span class="label">Alamat</span><a href="https://maps.app.goo.gl/JyRA4M7y44UbFyL69" target="_blank" rel="noopener">{{ config('services.business.address') }}</a></li>
            <li><span class="label">Status server</span><a href="https://kuma.routerverse.id/status/routerverse" target="_blank" rel="noopener">kuma.routerverse.id</a></li>
        </ul>
    </div>
</section>

@endsection
