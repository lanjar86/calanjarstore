# Calanjar Store (CodeIgniter 4)

Website jualan: Aplikasi Premium, Akun Game, Convert Saldo, dan Jasa Balikin Akun.
Order via WhatsApp / pembayaran QRIS, notifikasi pesanan lewat Telegram, panel admin.

**Mulai dari sini → [`docs/PANDUAN_CI4.md`](docs/PANDUAN_CI4.md)** (cara pasang, peta file lama → baru, URL baru).

Struktur:

```
app/        Config, Controllers, Models, Views, Libraries, Helpers, Database (Migrations & Seeds)
public/     assets (css, img, foto produk)  — index.php dari CI4
writable/   uploads_bukti (privat), ratelimit, cache, logs, session
database/   arsip SQL versi lama
docs/       panduan & README Telegram
.env        pengaturan (database, baseURL, Telegram) — jangan di-upload ke GitHub
```
