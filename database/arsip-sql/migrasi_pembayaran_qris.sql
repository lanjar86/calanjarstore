-- =======================================================
-- MIGRASI: Pemesanan & Pembayaran QRIS (Calanjar Store)
-- Jalankan SEKALI lewat phpMyAdmin (database: calanjarstore)
-- jika ingin menambah kolom secara manual.
-- (Catatan: website juga otomatis menambah kolom ini saat
--  halaman pesan.php / admin Pesanan pertama kali dibuka.)
-- Data pesanan lama TIDAK berubah.
-- =======================================================
ALTER TABLE pesanan
  ADD COLUMN kode_pesanan VARCHAR(30) NULL,
  ADD COLUMN no_wa        VARCHAR(20) NULL,
  ADD COLUMN jumlah       INT NOT NULL DEFAULT 1,
  ADD COLUMN total        INT NOT NULL DEFAULT 0,
  ADD COLUMN bukti_bayar  VARCHAR(255) NULL;
