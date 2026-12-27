{{-- Peta topologi: dua tab. Layar lebar memakai SVG, ponsel memakai alur tegak (teks SVG terlalu kecil bila diperkecil). --}}
<div class="win" data-tabs>
    <div class="win-tabs" role="tablist" aria-label="Pilih topologi">
        <button type="button" role="tab" id="tab-vpn" aria-controls="panel-vpn" aria-selected="true">VPN Remote</button>
        <button type="button" role="tab" id="tab-hs" aria-controls="panel-hs" aria-selected="false" tabindex="-1">Hotspot, FTTH, PPPoE</button>
    </div>

    {{-- ===== VPN Remote ===== --}}
    <div role="tabpanel" id="panel-vpn" aria-labelledby="tab-vpn" tabindex="0">
        <p class="topo-lead">Router di belakang NAT atau CGNAT tetap bisa Anda kelola dari mana saja. Router menyambung keluar ke server kami lewat tunnel, jadi tidak perlu IP publik di lokasi.</p>

        <svg class="topo-svg" viewBox="0 0 960 380" role="img" aria-labelledby="vpn-t vpn-d">
            <title id="vpn-t">Topologi VPN Remote</title>
            <desc id="vpn-d">Router MikroTik pelanggan tersambung lewat tunnel L2TP ke server VPN Routerverse. Dari server, port publik diteruskan ke Anda untuk Winbox dan WebFig, dan IP VPN dipakai Mikhmon Online untuk API router.</desc>

            <path class="tl tl-dash" d="M210 190 H380"/>
            <path class="tl" d="M580 150 H700 V80 H750"/>
            <path class="tl" d="M580 230 H700 V300 H750"/>

            <rect class="tn" x="10" y="140" width="200" height="100" rx="16"/>
            <text class="tt" x="28" y="182">Router MikroTik</text>
            <text class="ts" x="28" y="204">di belakang NAT/CGNAT</text>

            <rect class="tn tn-hub" x="380" y="110" width="200" height="160" rx="16"/>
            <text class="tt tt-hub" x="398" y="168">Server VPN</text>
            <text class="ts-hub" x="398" y="190">Routerverse</text>
            <text class="ts-hub" x="398" y="210">L2TP, IP VPN statis</text>

            <rect class="tn" x="750" y="30" width="200" height="100" rx="16"/>
            <text class="tt" x="768" y="72">Anda</text>
            <text class="ts" x="768" y="94">Winbox, WebFig</text>

            <rect class="tn" x="750" y="250" width="200" height="100" rx="16"/>
            <text class="tt" x="768" y="292">Mikhmon Online</text>
            <text class="ts" x="768" y="314">API 8728 via IP VPN</text>

            <text class="tlab" x="295" y="172" text-anchor="middle">Tunnel L2TP</text>
            <text class="tlab" x="592" y="122">port publik</text>
            <text class="tlab" x="592" y="137">20000-29999</text>
            <text class="tlab" x="592" y="222">IP VPN</text>

            <circle class="tb" cx="295" cy="212" r="13"/><text class="tbn" x="295" y="217">1</text>
            <circle class="tb" cx="480" cy="110" r="13"/><text class="tbn" x="480" y="115">2</text>
            <circle class="tb" cx="640" cy="172" r="13"/><text class="tbn" x="640" y="177">3</text>
            <circle class="tb" cx="640" cy="254" r="13"/><text class="tbn" x="640" y="259">4</text>
        </svg>

        <div class="topo-flow">
            <div class="fnode"><b>Router MikroTik</b><span>di belakang NAT/CGNAT</span></div>
            <div class="flink flink-tunnel"><em>1</em>Tunnel L2TP keluar ke server</div>
            <div class="fnode fnode-hub"><b>Server VPN Routerverse</b><span>L2TP, IP VPN statis</span></div>
            <div class="flink"><em>3</em>port publik 20000-29999 dan IP VPN</div>
            <div class="fpair">
                <div class="fnode"><b>Anda</b><span>Winbox, WebFig</span></div>
                <div class="fnode"><b>Mikhmon Online</b><span>API 8728 via IP VPN</span></div>
            </div>
        </div>

        <ol class="topo-steps">
            <li><span><b>Tunnel keluar.</b> Router pelanggan menempel script L2TP dari halaman Kelola (sudah dengan watchdog) dan tersambung ke server VPN.</span></li>
            <li><span><b>IP VPN statis.</b> Server memberi router itu IP VPN tetap, jadi alamat kelolanya tidak berubah walau IP internet di lokasi berganti.</span></li>
            <li><span><b>Port publik.</b> Server membuka port publik (rentang 20000 sampai 29999). NAT meneruskannya ke Winbox 8291, API 8728, WebFig 80, atau HTTPS 443 di router.</span></li>
            <li><span><b>Mikhmon Online.</b> Mikhmon memakai IP VPN yang sama untuk terhubung ke API router dan mengelola hotspot.</span></li>
        </ol>
    </div>

    {{-- ===== Hotspot, FTTH, PPPoE ===== --}}
    <div role="tabpanel" id="panel-hs" aria-labelledby="tab-hs" tabindex="0" hidden>
        <p class="topo-lead">Satu MikroTik memegang koneksi FTTH, melayani hotspot voucher dan pelanggan PPPoE bulanan sekaligus. Beginilah susunan yang kami konfigurasi.</p>

        <svg class="topo-svg" viewBox="0 0 960 430" role="img" aria-labelledby="hs-t hs-d">
            <title id="hs-t">Topologi hotspot, FTTH, dan PPPoE</title>
            <desc id="hs-d">Fiber dari ISP masuk ke ONT mode bridge lalu ke MikroTik. Dari MikroTik, hotspot melayani access point dan pengguna voucher, PPPoE server melayani pelanggan bulanan lewat switch. Mikhmon membuat voucher. ISP kedua bersifat opsional untuk load balance.</desc>

            <path class="tl" d="M140 215 H190"/>
            <path class="tl" d="M320 215 H370"/>
            <path class="tl tl-dash" d="M465 80 V150"/>
            <path class="tl" d="M560 190 H600 V75 H640"/>
            <path class="tl" d="M780 75 H820"/>
            <path class="tl" d="M560 240 H600 V355 H640"/>
            <path class="tl" d="M780 355 H820"/>
            <path class="tl tl-dash" d="M320 370 H465 V280"/>

            <rect class="tn" x="10" y="170" width="130" height="90" rx="16"/>
            <text class="tt" x="26" y="210">ISP FTTH</text>
            <text class="ts" x="26" y="232">fiber ke lokasi</text>

            <rect class="tn" x="190" y="170" width="130" height="90" rx="16"/>
            <text class="tt" x="206" y="210">ONT</text>
            <text class="ts" x="206" y="232">mode bridge</text>

            <rect class="tn tn-hub" x="370" y="150" width="190" height="130" rx="16"/>
            <text class="tt tt-hub" x="388" y="198">MikroTik</text>
            <text class="ts-hub" x="388" y="220">Hotspot dan PPPoE</text>
            <text class="ts-hub" x="388" y="240">WAN: PPPoE/DHCP</text>

            <rect class="tn" x="370" y="10" width="190" height="70" rx="16"/>
            <text class="tt" x="388" y="38">Mikhmon</text>
            <text class="ts" x="388" y="60">buat voucher hotspot</text>

            <rect class="tn" x="640" y="30" width="140" height="90" rx="16"/>
            <text class="tt" x="656" y="70">Access point</text>
            <text class="ts" x="656" y="92">pemancar WiFi</text>

            <rect class="tn" x="820" y="30" width="130" height="90" rx="16"/>
            <text class="tt" x="836" y="70">Pengguna</text>
            <text class="ts" x="836" y="92">login voucher</text>

            <rect class="tn" x="640" y="310" width="140" height="90" rx="16"/>
            <text class="tt" x="656" y="350">Switch</text>
            <text class="ts" x="656" y="372">PPPoE server</text>

            <rect class="tn" x="820" y="310" width="130" height="90" rx="16"/>
            <text class="tt" x="836" y="350">Pelanggan</text>
            <text class="ts" x="836" y="372">login PPPoE</text>

            <rect class="tn tn-opt" x="190" y="330" width="130" height="80" rx="16"/>
            <text class="tt" x="206" y="365">ISP kedua</text>
            <text class="ts" x="206" y="387">load balance</text>

            <circle class="tb" cx="165" cy="193" r="13"/><text class="tbn" x="165" y="198">1</text>
            <circle class="tb" cx="487" cy="115" r="13"/><text class="tbn" x="487" y="120">2</text>
            <circle class="tb" cx="600" cy="132" r="13"/><text class="tbn" x="600" y="137">3</text>
            <circle class="tb" cx="600" cy="300" r="13"/><text class="tbn" x="600" y="305">4</text>
            <circle class="tb" cx="392" cy="348" r="13"/><text class="tbn" x="392" y="353">5</text>
        </svg>

        <div class="topo-flow">
            <div class="fnode"><b>ISP FTTH</b><span>fiber ke lokasi</span></div>
            <div class="flink"><em>1</em>fiber masuk ke ONT</div>
            <div class="fnode"><b>ONT</b><span>mode bridge</span></div>
            <div class="flink"><em>1</em>koneksi dipegang MikroTik</div>
            <div class="fnode fnode-hub"><b>MikroTik</b><span>Hotspot dan PPPoE, WAN: PPPoE/DHCP</span></div>
            <div class="flink"><em>2</em>voucher dibuat lewat Mikhmon</div>
            <div class="fnode"><b>Mikhmon</b><span>buat voucher hotspot</span></div>
            <div class="flink"><em>3</em>hotspot dan <em>4</em>PPPoE server</div>
            <div class="fpair">
                <div class="fnode"><b>Access point</b><span>pengguna login voucher</span></div>
                <div class="fnode"><b>Switch</b><span>pelanggan login PPPoE</span></div>
            </div>
            <div class="flink flink-tunnel"><em>5</em>opsional: ISP kedua untuk load balance</div>
            <div class="fnode fnode-opt"><b>ISP kedua</b><span>load balance</span></div>
        </div>

        <ol class="topo-steps">
            <li><span><b>FTTH ke ONT bridge.</b> Fiber dari ISP masuk ke ONT yang dibuat mode bridge, supaya MikroTik yang memegang koneksi (PPPoE client atau DHCP).</span></li>
            <li><span><b>Voucher lewat Mikhmon.</b> Mikhmon membuat voucher dan mengelola pengguna hotspot di MikroTik.</span></li>
            <li><span><b>Hotspot.</b> Port hotspot melayani access point. Pengguna masuk dengan voucher, dengan batas waktu atau kuota.</span></li>
            <li><span><b>PPPoE server.</b> Port PPPoE melayani pelanggan bulanan lewat switch. Tiap pelanggan punya username, password, dan limit sendiri.</span></li>
            <li><span><b>Dua ISP.</b> Load balance membagi beban dan pisah trafik memisahkan game, streaming, dan browsing agar bandwidth terpakai efisien.</span></li>
        </ol>
    </div>
</div>
