# Calanjar Store — versi CodeIgniter 4

Website ini sudah dimigrasi dari PHP native ke **CodeIgniter 4 (CI4)**.
Tampilan, menu, tema merah, alur order WhatsApp, pembayaran QRIS, upload foto, dan notifikasi
Telegram **tetap sama**. Yang berubah hanya cara kodenya disusun (Controller, Model, View, Routes).

> Folder ini berisi **kode aplikasi kamu saja** (`app/`, `public/assets`, `writable/`, `.env`).
> Mesin CI4-nya (folder `vendor/`, `public/index.php`, `spark`, dll.) kamu unduh sekali lewat
> Composer di langkah 1, lalu kode ini ditimpakan di atasnya.

## Persyaratan
- PHP **7.4 atau lebih baru** (cek: `php -v`; CI4 versi terbaru butuh PHP 8.2 — Composer otomatis memilih versi CI4 yang cocok dengan PHP kamu, sudah diuji di CI4 4.4, 4.6, dan 4.7), ekstensi `intl`, `mbstring`, `curl`, `fileinfo`, `mysqli` aktif
  (di Laragon semuanya sudah ada; kalau `intl` belum aktif, nyalakan di Menu → PHP → Extensions).
- MySQL (Laragon sudah ada) dan Composer (Laragon sudah ada).

## Langkah pemasangan

**1. Unduh kerangka CI4** (buka Terminal Laragon, masuk ke folder `www`):
```
cd C:\laragon\www
composer create-project codeigniter4/appstarter calanjarstore-ci4
```
> Kalau PHP kamu 8.1, pakai `codeigniter4/appstarter:^4.6`; kalau PHP 7.4 / 8.0, pakai `codeigniter4/appstarter:^4.4`.

**2. Salin isi folder ini ke atas folder tadi** (copy semua isi, pilih *Replace / Timpa* jika ditanya).
Yang ikut tersalin: `app/`, `public/assets/`, `writable/`, `docs/`, `database/`, `.env`, `.env.example`,
`.gitignore`, dan `.git` (riwayat Git kamu tetap ada). Contoh dengan satu perintah (ganti `C:\lokasi\zip`):
```
robocopy "C:\lokasi\zip\calanjarstore" "C:\laragon\www\calanjarstore-ci4" /E /IS /IT
```
> Jangan menghapus file bawaan CI4 (`vendor`, `spark`, `public\index.php`, `public\.htaccess`, dst.).

**3. Cek file `.env`** (sudah terisi sesuai pengaturan lama):
- `app.baseURL` — alamat website (default `http://localhost:8080/`).
- `database.default.*` — database `calanjarstore`, user `root`, password kosong (sama seperti `config.php` lama).
- `toko.nomorWa` — nomor WhatsApp admin.
- `TELEGRAM_BOT_TOKEN` / `TELEGRAM_CHAT_ID` — sudah dibawa dari `.env` lama.

**4. Siapkan database** (di folder `calanjarstore-ci4`):

- Kalau database `calanjarstore` **sudah ada dan berisi data** (milikmu yang sekarang):
  ```
  php spark migrate
  ```
  Aman: tabel yang sudah ada tidak diubah, hanya menambah yang belum ada.
- Kalau **database baru/kosong**: buat dulu database `calanjarstore` di phpMyAdmin
  (collation `utf8mb4_general_ci`), lalu:
  ```
  php spark migrate
  php spark db:seed DatabaseSeeder
  ```
  Admin bawaan: **admin / admin123** → segera ganti.

**5. Jalankan**
```
php spark serve
```
Buka http://localhost:8080 (website) dan http://localhost:8080/admin/login (admin).
Kalau mau pakai virtual host Laragon (`namaproject.test`), arahkan *document root* ke folder `public`
dan sesuaikan `app.baseURL` di `.env`.

## Peta file lama → baru

| Dulu (PHP native) | Sekarang (CI4) |
|---|---|
| `config.php` (konstanta, fungsi bantu) | `app/Config/Toko.php`, `app/Helpers/toko_helper.php`, `.env` |
| koneksi PDO di `config.php` | `.env` (`database.default.*`) + `app/Models/*` |
| `includes/header.php`, `footer.php` | `app/Views/layouts/main.php` |
| `admin/includes/*` | `app/Views/layouts/admin.php`, `app/Controllers/Admin/AdminController.php` (cek login + CSRF) |
| `includes/telegram.php` | `app/Libraries/Telegram.php`, `app/Libraries/BatasLaju.php` |
| `proses_upload_foto()` | `app/Libraries/UploadFoto.php` |
| `index.php`, `aplikasi-premium.php`, … | `app/Controllers/*` + `app/Views/*` |
| `pesan.php`, `order.php` | `app/Controllers/Pesan.php`, `Order.php` |
| `admin/*.php` | `app/Controllers/Admin/*` + `app/Views/admin/*` |
| `database.sql` | `app/Database/Migrations/*` + `app/Database/Seeds/DatabaseSeeder.php` |
| `uploads_bukti/` | `writable/uploads_bukti/` |
| `assets/` | `public/assets/` |

## URL baru

| Halaman | URL |
|---|---|
| Beranda | `/` |
| Aplikasi Premium / detail | `/aplikasi-premium`, `/aplikasi-premium/3` |
| Akun Game / detail | `/akun-game`, `/akun-game/2` |
| Convert Saldo, Jasa Balikin | `/convert-saldo`, `/jasa-balikin-akun` |
| Cara Order, Testimoni, FAQ, Garansi, Kontak | `/cara-order`, `/testimoni`, `/faq`, `/garansi`, `/kontak` |
| Pesan & bayar QRIS | `/pesan/premium/3`, `/pesan/game/2` |
| Admin | `/admin/login`, `/admin/dashboard`, `/admin/aplikasi-premium`, `/admin/akun-game`, `/admin/convert-saldo`, `/admin/jasa-balikin`, `/admin/pesanan`, `/admin/tes-telegram` |

## Yang sedikit berubah (disengaja)
- Tombol **Hapus** di admin sekarang memakai form POST + token CSRF (dulu link biasa), supaya tidak bisa dipicu dari situs lain.
- Pesan "berhasil disimpan" di admin memakai *flash message* CI4 (bukan `?pesan=` di URL).
- Form login admin sekarang juga dilindungi token CSRF, dan session diperbarui saat login berhasil.
- Pembatas laju (anti-spam) menyimpan datanya di `writable/ratelimit/`.

## Sebelum website dipakai online
1. Ganti password admin bawaan (`admin123`).
2. Di `.env` ubah `CI_ENVIRONMENT = production` dan isi `app.baseURL` dengan alamat domain (https).
3. Arahkan *document root* hosting ke folder `public/` (jangan ke folder utama).
4. Buat ulang token bot Telegram lewat @BotFather (`/revoke`) lalu isi di `.env`.
