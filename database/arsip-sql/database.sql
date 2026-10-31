-- =======================================================
-- DATABASE.SQL - Calanjar Store (versi MySQL)
-- Gunakan file ini jika ingin pakai MySQL/phpMyAdmin
-- (bukan SQLite bawaan). Import via phpMyAdmin, lalu
-- aktifkan blok "MODE MYSQL" di config.php.
-- =======================================================

CREATE DATABASE IF NOT EXISTS calanjarstore CHARACTER SET utf8mb4;
USE calanjarstore;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE aplikasi_premium (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(30) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  durasi VARCHAR(50),
  metode_login VARCHAR(150),
  harga INT NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  garansi VARCHAR(150),
  gambar VARCHAR(255),
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE akun_game (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(30) NOT NULL,
  nama_game VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  rank_akun VARCHAR(100),
  skin_hero VARCHAR(255),
  server VARCHAR(100),
  harga INT NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  garansi VARCHAR(150),
  gambar VARCHAR(255),
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP
);
-- Catatan: kolom "rank" adalah reserved word di beberapa versi MySQL,
-- pada versi MySQL file ini pakai nama kolom "rank_akun".
-- Jika kode PHP memakai $g['rank'], sesuaikan query SELECT dengan alias:
-- SELECT *, rank_akun AS rank FROM akun_game

CREATE TABLE convert_saldo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  info_rate TEXT,
  minimal VARCHAR(100),
  catatan TEXT
);

CREATE TABLE jasa_balikin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  proses_kerja TEXT,
  harga VARCHAR(100),
  garansi VARCHAR(150),
  catatan TEXT
);

CREATE TABLE testimoni (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  pesan TEXT NOT NULL,
  rating TINYINT DEFAULT 5,
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE faq (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pertanyaan VARCHAR(255) NOT NULL,
  jawaban TEXT NOT NULL
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jenis VARCHAR(30) NOT NULL,
  keterangan VARCHAR(255) NOT NULL,
  nama_pelanggan VARCHAR(100),
  status VARCHAR(30) NOT NULL DEFAULT 'Konfirmasi',
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
  kode_pesanan VARCHAR(30) NULL,
  no_wa VARCHAR(20) NULL,
  jumlah INT NOT NULL DEFAULT 1,
  total INT NOT NULL DEFAULT 0,
  bukti_bayar VARCHAR(255) NULL
);

-- Admin default: username = admin , password = admin123
-- Hash di bawah ini SUDAH VALID (bcrypt), langsung bisa dipakai login.
INSERT INTO admin (username, password) VALUES
('admin', '$2b$10$rNK6nW2OY0shSp7.XrvAb.9SWPaptQcpY77xbhCVNSyjETu5jpDUe');

INSERT INTO aplikasi_premium (kode,nama,deskripsi,durasi,metode_login,harga,stok,garansi) VALUES
('NP001','Netflix Premium 1 Bulan','Akun sharing 1 profil, kualitas Ultra HD 4K.','1 Bulan','Login akun / Sharing profil',25000,10,'Garansi full 30 hari'),
('SP002','Spotify Premium 1 Bulan','Upgrade akun sendiri / family plan.','1 Bulan','Invite Family / Upgrade akun sendiri',15000,15,'Garansi full 30 hari'),
('CN003','Canva Pro 1 Bulan','Akses semua fitur premium Canva.','1 Bulan','Invite email',10000,20,'Garansi selama masa aktif');

INSERT INTO akun_game (kode,nama_game,deskripsi,rank_akun,skin_hero,server,harga,stok,garansi) VALUES
('AG001','Mobile Legends','Akun Mythic, koleksi skin lengkap.','Mythic','50+ Skin Epic/Legend','Asia',350000,3,'Garansi 3x24 jam'),
('AG002','Free Fire','Akun full skin bundle + koleksi senjata.','Grandmaster','Bundle lengkap','Indonesia',200000,5,'Garansi 3x24 jam'),
('AG003','Genshin Impact','AR 55, banyak karakter 5 bintang.','AR 55','10+ Karakter 5 bintang','Asia',500000,2,'Garansi 3x24 jam');

INSERT INTO convert_saldo (judul, info_rate, minimal, catatan) VALUES
('Convert Saldo DANA / OVO / GoPay / ShopeePay','Rate mengikuti update harian, chat admin untuk rate terbaru','Minimal convert Rp 20.000','Proses 5-15 menit setelah pembayaran dikonfirmasi');

INSERT INTO jasa_balikin (judul, proses_kerja, harga, garansi, catatan) VALUES
('Jasa Balikin Akun Game / Sosmed','Kirim detail akun & bukti kepemilikan ke admin, proses pengecekan dan pemulihan akun','Mulai Rp 50.000 (tergantung tingkat kesulitan)','Garansi uang kembali jika gagal','Proses 1-3 hari kerja tergantung kasus');

INSERT INTO testimoni (nama, pesan, rating) VALUES
('Rizky A.','Prosesnya cepat banget, order Netflix langsung dikirim kurang dari 5 menit!',5),
('Dewi S.','Akun ML nya sesuai deskripsi, adminnya juga ramah dan fast respon.',5),
('Fajar P.','Convert saldo aman dan ratenya bersaing dibanding tempat lain.',4);

INSERT INTO faq (pertanyaan, jawaban) VALUES
('Bagaimana cara order?','Pilih produk/layanan yang diinginkan, klik tombol ORDER, kamu akan diarahkan ke WhatsApp dengan template chat otomatis. Tinggal kirim dan tunggu balasan admin.'),
('Apakah ada garansi?','Ya, setiap produk dan layanan memiliki garansi sesuai keterangan pada masing-masing halaman detail produk.'),
('Metode pembayaran apa saja?','Pembayaran mengikuti instruksi yang diberikan admin melalui chat WhatsApp setelah order dikonfirmasi.'),
('Berapa lama proses pengiriman?','Untuk aplikasi premium & akun game biasanya instant setelah pembayaran. Untuk jasa balikin akun & convert saldo mengikuti keterangan pada halaman layanan.');
