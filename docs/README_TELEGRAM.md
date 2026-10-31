# Integrasi Telegram Bot — Calanjar Store

Setiap pesanan baru (setelah pelanggan menekan **Kirim Pesanan**) otomatis mengirim ke Telegram Anda:
1. **Pesan teks** "🔔 PESANAN BARU!" (nama, WhatsApp, produk, jumlah, total, tanggal, nomor pesanan, status).
2. **Foto bukti pembayaran** (`sendPhoto`) dengan caption berisi info pesanan yang sama.

Semua dikirim dari **server (PHP)**. Token tidak pernah masuk ke HTML/JavaScript yang dilihat pengunjung.

## 1. Membuat bot & mengambil nilai konfigurasi
1. Di Telegram buka **@BotFather** → kirim `/newbot` → ikuti petunjuk → salin **token** (bentuk `123456789:AAH...`).
2. Buka bot baru Anda dan tekan **Start** (wajib, kalau tidak bot tidak boleh mengirim pesan ke Anda).
3. Ambil **Chat ID**:
   - Kirim pesan apa saja ke bot Anda, lalu buka di browser:
     `https://api.telegram.org/bot<TOKEN_ANDA>/getUpdates`
     dan cari `"chat":{"id":123456789`. Angka itu Chat ID Anda.
   - (Alternatif: chat ke **@userinfobot**, ia menampilkan ID Anda.)
   - Untuk **grup**: tambahkan bot ke grup, kirim pesan di grup, lalu `getUpdates`; ID grup berawalan minus (mis. `-1001234567890`).
   - ⚠️ Jangan membagikan URL `getUpdates` yang berisi token ke siapa pun.

## 2. Mengisi `.env`
1. Salin `.env.example` menjadi **`.env`** (di folder yang sama dengan `config.php`).
2. Isi:
   ```
   TELEGRAM_BOT_TOKEN=123456789:AAHxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
   TELEGRAM_CHAT_ID=123456789
   ```
   Satu variabel per baris, tanpa spasi di sekitar `=`.
3. Tidak perlu restart server. Jangan commit `.env` ke Git (sudah ada di `.gitignore`).

**Perlindungan `.env`:** `.htaccess` (Apache) sudah memblokir akses `.env` dan `*.sql` lewat browser. Jika memakai Nginx, tambahkan `location ~ /\.env { deny all; }`. Jika memakai `php -S`, jalankan dengan router: `php -S localhost:8000 router.php`.

## 3. Menguji (tanpa membuat pesanan sungguhan)
Login admin → menu **🔔 Tes Telegram**:
1. **Tes Koneksi Bot** — memanggil `getMe`, menampilkan username bot jika token benar.
2. **Tes Kirim Pesan** — pesan uji masuk ke Telegram.
3. **Tes Kirim Foto** — mengirim logo toko memakai `sendPhoto`.
4. **Simulasi Pesanan Baru** — pesan + foto persis seperti notifikasi asli (tidak menyimpan apa pun ke database).

## 4. Menguji alur pesanan asli
1. Buka website di **HP dan desktop** → pilih produk → **Pesan Sekarang**.
2. Isi nama, WhatsApp, jumlah → upload bukti (JPG/PNG ≤ 5 MB) → **Kirim Pesanan**.
3. Telegram menerima pesan + foto; halaman sukses menampilkan nomor pesanan.
4. Di **Admin → Pesanan**, status awal = **Menunggu Verifikasi**. Cek bukti → ubah manual ke **Lunas** atau **Ditolak**.

## 5. Status pesanan
`Menunggu Pembayaran` · `Menunggu Verifikasi` · `Lunas` · `Ditolak`
(+ `Konfirmasi`, `Proses`, `Pengiriman`, `Selesai` untuk pesanan WhatsApp lama / tahap pengiriman).
Sistem **tidak pernah** mengubah status ke Lunas otomatis. Memilih Lunas meminta konfirmasi. Pesanan berstatus `Pembayaran` (versi lama) otomatis menjadi `Menunggu Verifikasi`.

## 6. Keamanan yang diterapkan
- Token hanya dibaca server dari `.env`; tidak ditampilkan di halaman, log, maupun pesan error (dibersihkan otomatis).
- Telegram hanya dipanggil **setelah** validasi lolos dan pesanan tersimpan; tidak ada endpoint publik yang langsung mengirim ke Telegram.
- Anti-spam: token CSRF, kolom jebakan (honeypot), batas 5 pesanan/10 menit per IP, 3/10 menit per nomor WhatsApp, dan batas cadangan 60 notifikasi/jam untuk seluruh toko.
- Bukti pembayaran: hanya JPG/PNG, maks 5 MB, dicek MIME + isi gambar, disimpan di folder privat.
- Jika Telegram gagal/mati, **pesanan tetap tersimpan** (cek admin) dan kegagalan dicatat di error log PHP.

## 7. Masalah umum
| Gejala | Penyebab / solusi |
|---|---|
| "Belum diisi / format salah" | `.env` belum dibuat, nama variabel salah, atau masih berisi `ISI_TOKEN_BOT_SAYA`. |
| `Unauthorized` (401) | Token salah / sudah di-revoke. |
| `chat not found` (400) | Chat ID salah, atau Anda belum menekan **Start** pada bot. |
| `bot was blocked by the user` (403) | Bot diblokir; buka bot lalu Start lagi. |
| cURL error 60 | PHP lokal belum punya sertifikat CA: unduh `cacert.pem` dari curl.se, set `curl.cainfo="path\cacert.pem"` di `php.ini`, restart server. **Jangan** mematikan verifikasi SSL. |
| Ekstensi cURL belum aktif | Aktifkan `extension=curl` di `php.ini`. |
| Token sempat bocor | Di @BotFather: `/revoke`, lalu perbarui `.env`. |

## 8. Catatan
- Pengiriman berjalan sinkron saat pelanggan menekan Kirim Pesanan (biasanya < 2 detik; maksimal sekitar 12 detik per panggilan jika Telegram lambat).
- Jika berada di belakang proxy/CDN (mis. Cloudflare), batas per IP memakai `REMOTE_ADDR` sehingga bisa terhitung satu IP untuk semua pengunjung — beri tahu saya bila ini kasus Anda.
- Pengaturan `display_errors` di `config.php` masih `1` (bawaan lama). Untuk website yang sudah online, ubah ke `0`.
