# DESIGN.md: Routerverse

Status: disetujui pemilik (Des 2026): gaya gelap ala kiro.dev, dengan dua mode. Permintaan "seperti Kiro" datang dari pemilik, jadi R-30 tidak dilanggar; yang ditiru hanya suasananya, bukan tata letaknya.

Dial: ENERGY 2 / RHYTHM 2 / MOTION 1

Design Read: layanan setting jaringan dan remote server untuk pemilik RT/RW Net, warnet, dan kantor kecil di Indonesia, bahasa Indonesia, gaya tegas dan teknis tapi hangat, dial ENERGY 2 / RHYTHM 2 / MOTION 1.

## Identitas

- Nama: Routerverse (routerverse.web.id)
- Usaha: jasa setting dan konfigurasi jaringan (MikroTik, PPPoE, load balance, VPN, hotspot), remote server, hosting, dan template voucher hotspot.
- Pembeli: orang teknis lapangan yang butuh jaringannya jalan, bukan pembaca brosur. Mereka membuka situs dari HP, sering di luar ruangan.
- Kepribadian: to the point, bisa dipercaya karena menunjukkan pekerjaan nyata, tidak berlebihan.

## Palet (inti 2 + 1 aksen, sisanya netral)

| Peran | Gelap | Terang | Alasan |
|---|---|---|---|
| Inti 1: Indigo Routerverse | #3B46F2 (teks tautan #A3ABFF) | #3B46F2 (teks tautan #2F39D6) | Diambil dari awan di logo; satu-satunya warna merek, bukan ungu bawaan |
| Inti 2: Tinta biru malam | latar #07080F, permukaan #0F1120 | latar #F7F7FC, teks #0E1230 | Satu keluarga dengan indigo, bukan hitam netral |
| Aksen: Amber | #E0A15A | #8A5200 (teks), #E0A15A (tombol) | Hanya harga dan tombol WhatsApp |
| Panel fokus | lavender #D9DCFF | #DDE0FF | Satu panel besar per halaman: peta topologi |
| Status | hijau, merah, amber | hijau #0B7A55, merah #B4213F | Hanya status pesanan dan bayar |

Kontras semua teks 4.5:1 ke atas di kedua mode. Tanpa gradien, tanpa glow, tanpa latar grid.

## Tipografi

- Judul: Poppins SemiBold dan Bold. Alasan: bentuk bulat geometrisnya senada dengan awan di logo, file sudah ada di `public/font`. Bukan Space Grotesk atau Inter.
- Isi: tumpukan font sistem. Alasan: pembeli memakai HP dengan kuota terbatas, teks langsung tampil.
- Monospace sistem hanya untuk nilai literal yang memang disalin (nomor rekening). Label diagram memakai font isi, bukan gaya terminal.

## Motif identitas

Busur sinyal dari logo: satu kali per judul section dan sekali besar terpotong di hero. Bukan pola latar.

## Bentuk

Radius tombol dan input 12px, kartu 16px, panel fokus 28 sampai 40px. Tidak ada bentuk pil. Bayangan hanya pada dialog pembayaran.

## Komposisi (RHYTHM 2)

Hero dengan daftar "Yang baru" (tiga tautan nyata), peta topologi (VPN dan hotspot/FTTH/PPPoE, dua tab), baris layanan setting jaringan, merek perangkat yang ditangani, paket remote server sebagai baris, panel hosting, produk template, langkah pesan (empat langkah sesuai alur poin dan Duitku), kontak. Topologi memakai SVG di layar lebar dan alur tegak di ponsel.

## Gerak (MOTION 1)

Hanya hover, fokus, menu, tab, dan ganti tema. Mati pada `prefers-reduced-motion`.

## Tema (R-21, R-34)

Dua mode. Bawaan mengikuti sistem, tombol di header menyimpan pilihan (`rv-theme`). Gelap sebagai bawaan wajar untuk audiens teknisi jaringan; terang tersedia untuk dipakai siang hari di luar ruangan. Keduanya diuji di 1280 dan 390 piksel.

## Tombol WhatsApp melayang

Tidak dipakai di beranda karena menutupi diagram; beranda sudah punya tiga tombol WhatsApp. Tetap ada di halaman katalog.

## Siap payment gateway

Halaman pembayaran dirancang untuk beberapa metode (QRIS statis dan transfer BCA sekarang, gateway nanti) dengan status pesanan yang jelas: menunggu bayar, lunas, kedaluwarsa, gagal. Setiap status punya tampilan sendiri, termasuk kondisi memuat dan galat. Tidak ada kode gateway dipasang sampai penyedia dipilih.

## Aturan teks

- Bahasa Indonesia sehari-hari, kalimat pendek, tanpa tanda pisah panjang.
- Tombol menyebut tindakannya: "Daftar dan Pesan", "Chat Admin di WhatsApp", "Lihat Template Voucher".
- Tanpa angka, klien, uptime, atau testimoni sampai ada data asli dengan sumber.
