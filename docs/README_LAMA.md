# Calanjar Store — Website Jualan (PHP)

## 🔔 Update: Notifikasi Telegram
- Pesanan baru + foto bukti pembayaran otomatis dikirim ke Telegram pemilik toko. Panduan lengkap: **README_TELEGRAM.md**.
- Status pesanan: Menunggu Pembayaran, Menunggu Verifikasi, Lunas, Ditolak (Lunas hanya diset manual oleh admin).
- Konfigurasi di file `.env` (salin dari `.env.example`). Tes di Admin → 🔔 Tes Telegram.

## 🆕 Update: Pemesanan & Pembayaran QRIS
- Tombol **Pesan Sekarang** di detail Aplikasi Premium & Akun Game → halaman `pesan.php` (isi nama, WhatsApp, jumlah → scan QRIS → upload bukti → Kirim Pesanan).
- Gambar QRIS ada di `assets/img/qris.png` (ganti file ini jika QRIS berubah, nama file tetap sama). Tanpa payment gateway / API.
- Bukti pembayaran (JPG/JPEG/PNG, maks 5 MB) disimpan privat di `writable/uploads_bukti/` dan hanya bisa dilihat admin lewat **Admin → Pesanan → Lihat Bukti**.
- Pesanan baru berstatus **Pembayaran** (= menunggu verifikasi). Admin cek bukti → ubah status ke **Proses** → dst.
- Kolom baru tabel `pesanan` ditambahkan otomatis, atau jalankan `migrasi_pembayaran_qris.sql` di phpMyAdmin.
- Convert Saldo & Jasa Balikin Akun tetap memakai alur WhatsApp seperti sebelumnya.

## 🆕 Update Terbaru
- **Tema warna merah** di seluruh halaman (sebelumnya biru).
- **Logo & nama "Calanjar Store"** tampil di navbar dan footer (`assets/img/logo.jpg`, ganti file ini kapan saja dengan logo baru asal nama file sama).
- **Upload foto produk** — admin sekarang bisa upload foto asli untuk tiap Aplikasi Premium & Akun Game lewat halaman admin (`admin/aplikasi_premium.php` & `admin/akun_game.php`). Foto otomatis muncul di halaman depan menggantikan ikon emoji. Foto tersimpan di `assets/uploads/produk/`.
- **Panel admin lengkap** (`/admin`) sekarang benar-benar tersedia: login, dashboard, CRUD Aplikasi Premium, CRUD Akun Game, edit info Convert Saldo & Jasa Balikin Akun, serta kelola Pesanan Masuk → Proses → Arsip.


Website ini dibuat berdasarkan flowchart "Flowchart Website Jualan Calanjar Store", terdiri dari:

- **Sisi User/Pembeli**: Beranda → Pilih Menu (Aplikasi Premium, Akun Game, Convert Saldo, Jasa Balikin Akun) → Detail Produk → Cek Stok → Klik ORDER → Diarahkan ke WhatsApp dengan template chat otomatis.
- **Sisi Admin/Penjual**: Login → Dashboard → Kelola Data (CRUD) → Pesanan Masuk → Proses Pesanan (Konfirmasi → Pembayaran → Proses → Pengiriman) → Arsip Pesanan (Selesai).

## 🚀 Cara Menjalankan (Lokal / XAMPP)

**Opsi A — pakai PHP built-in server (paling cepat, tanpa install apa-apa selain PHP):**

1. Pastikan PHP sudah terinstall (PHP 7.4+ / 8.x, dengan ekstensi `pdo_sqlite` aktif — biasanya sudah default aktif).
2. Buka terminal, masuk ke folder `calanjarstore`.
3. Jalankan:
   ```
   php -S localhost:8000
   ```
4. Buka browser ke `http://localhost:8000`.
5. Database SQLite (`data/store.sqlite`) akan **otomatis dibuat + diisi data contoh** saat pertama kali diakses. Tidak perlu setup database manual.

**Opsi B — pakai XAMPP/Laragon:**

1. Copy folder `calanjarstore` ke folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Pastikan ekstensi PHP `pdo_sqlite` aktif di `php.ini` (defaultnya sudah aktif di XAMPP).
3. Buka `http://localhost/calanjarstore/`.
4. Jika folder ada di subfolder, isi `BASE_URL` di `config.php` sesuai kebutuhan (defaultnya sudah otomatis cocok untuk kebanyakan kasus).

**Opsi C — pakai MySQL/hosting cPanel (opsional):**

1. Import `database.sql` lewat phpMyAdmin.
2. Buka `config.php`, matikan (comment) blok **MODE SQLITE**, aktifkan blok **MODE MYSQL**, isi host/nama db/user/password sesuai hosting kamu.
3. Karena kolom `rank` pada tabel `akun_game` versi MySQL diberi nama `rank_akun` (karena `rank` reserved word di MySQL 8+), ubah query `SELECT * FROM akun_game` di `akun-game.php`, `akun-game-detail.php`, dan `admin/akun_game.php` menjadi `SELECT *, rank_akun AS rank FROM akun_game`.
4. Hash password admin di `database.sql` hanya contoh — disarankan tetap pakai mode SQLite dulu (admin default sudah otomatis ter-generate dengan aman), atau update manual passwordnya lewat query:
   ```sql
   UPDATE admin SET password = '<hasil password_hash PHP>' WHERE username = 'admin';
   ```

## 🔑 Login Admin Default

- URL: `/admin/login.php`
- Username: `admin`
- Password: `admin123`

**Segera ganti password ini setelah login pertama kali** (lewat query database, karena belum ada halaman ganti password otomatis — bisa ditambahkan menyusul).

## ⚙️ Pengaturan Penting

Buka `config.php`, ubah:

```php
define('NOMOR_WA', '6281234567890'); // Ganti dengan nomor WhatsApp admin toko (format 62xxxxxxxxxx, tanpa +/spasi/strip)
```

## 📁 Struktur Folder

```
calanjarstore/
├── config.php                  # Koneksi database + fungsi bantu
├── database.sql                # Skema MySQL (opsional)
├── index.php                   # Beranda (pilih menu)
├── aplikasi-premium.php        # Daftar produk aplikasi premium
├── aplikasi-premium-detail.php # Detail produk + cek stok + tombol order
├── akun-game.php               # Daftar akun game
├── akun-game-detail.php        # Detail akun + cek stok + tombol order
├── convert-saldo.php           # Halaman layanan convert saldo
├── jasa-balikin-akun.php       # Halaman layanan jasa balikin akun
├── order.php                   # Bangun template chat & redirect ke WhatsApp
├── cara-order.php / testimoni.php / faq.php / garansi.php / kontak.php
├── includes/                   # header.php, footer.php (navbar & footer user)
├── assets/css/style.css        # Semua styling
├── data/store.sqlite           # Database SQLite (otomatis terbuat)
└── admin/
    ├── login.php / logout.php
    ├── dashboard.php
    ├── aplikasi_premium.php    # CRUD Aplikasi Premium
    ├── akun_game.php           # CRUD Akun Game
    ├── convert_saldo.php       # Edit info layanan
    ├── jasa_balikin.php        # Edit info layanan
    ├── pesanan.php             # Pesanan Masuk → Proses → Arsip
    └── includes/                # auth.php, admin_header.php, admin_footer.php
```

## 🔄 Alur Sesuai Flowchart

1. Pengunjung buka website → Halaman Beranda → Pilih salah satu dari 4 menu.
2. Pilih produk/layanan → cek stok tersedia/habis → jika tersedia klik tombol **ORDER**.
3. Sistem membuat **template chat otomatis** sesuai jenis produk (lihat `order.php`) dan mengarahkan ke `wa.me/<nomor_admin>`.
4. Pelanggan konfirmasi & bayar sesuai instruksi admin di WhatsApp.
5. Admin login ke `/admin` → memantau **Pesanan Masuk** → mengubah status (Konfirmasi → Pembayaran → Proses → Pengiriman → **Selesai/Arsip**).
6. Admin mengelola stok/data produk lewat menu **Kelola Data**.

Selamat menjalankan toko online-nya! 🛒
