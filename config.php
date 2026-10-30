<?php
/**
 * CONFIG.PHP - Calanjar Store
 * Koneksi database + fungsi bantu global.
 *
 * Default: SQLite (tanpa perlu setup server database, tinggal jalan).
 * Kalau mau pakai MySQL (cPanel/phpMyAdmin), tinggal ganti bagian
 * "KONEKSI DATABASE" di bawah dengan kredensial MySQL kamu.
 * Struktur tabel MySQL sudah disiapkan di file database.sql
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Jakarta');

// ================= PENGATURAN TOKO =================
define('NAMA_TOKO', 'Calanjar Store');
define('NOMOR_WA', '6281234567890'); // GANTI dengan nomor WhatsApp admin (format 62xxxx tanpa +)

// BASE_URL dideteksi otomatis dari lokasi folder project ini di dalam webroot,
// supaya CSS/gambar tetap tampil baik di root domain maupun di subfolder (mis. /calanjarstore).
$folderProject = str_replace('\\', '/', __DIR__);
$docRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
$basePathOtomatis = ($docRoot !== '' && strpos($folderProject, $docRoot) === 0)
    ? rtrim(substr($folderProject, strlen($docRoot)), '/')
    : '';
define('BASE_URL', $basePathOtomatis); // isi manual di sini jika deteksi otomatis kurang tepat, misal '/calanjarstore'

// ================= UPLOAD FOTO PRODUK =================
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/produk/'); // folder fisik penyimpanan foto
define('UPLOAD_URL', 'assets/uploads/produk/');            // path relatif untuk ditampilkan di <img>
if (!is_dir(UPLOAD_DIR)) { @mkdir(UPLOAD_DIR, 0755, true); }

// ================= KONEKSI DATABASE =================
define('MODE_DB', 'mysql'); // 'mysql' = pakai database MySQL kamu, 'sqlite' = otomatis (tanpa setup)

/*
// --- MODE SQLITE (alternatif, plug and play tanpa perlu setup database) ---
$dbFile = __DIR__ . '/data/store.sqlite';
$dbBaru = !file_exists($dbFile);

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}
*/

// --- MODE MYSQL (aktif, pakai database "calanjarstore" yang sudah kamu import) ---
$dbBaru = false; // MySQL: tabel sudah dibuat lewat database.sql, tidak perlu auto-create
$host = 'localhost';
$dbname = 'calanjarstore';
$user = 'root';
$pass = ''; // GANTI jika user root MySQL/Laragon kamu pakai password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

// ================= AUTO BUAT TABEL (khusus SQLite, sekali jalan) =================
if ($dbBaru) {
    $pdo->exec("CREATE TABLE admin (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL
    )");

    $pdo->exec("CREATE TABLE aplikasi_premium (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        kode TEXT NOT NULL,
        nama TEXT NOT NULL,
        deskripsi TEXT,
        durasi TEXT,
        metode_login TEXT,
        harga INTEGER NOT NULL DEFAULT 0,
        stok INTEGER NOT NULL DEFAULT 0,
        garansi TEXT,
        gambar TEXT,
        dibuat_pada TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE akun_game (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        kode TEXT NOT NULL,
        nama_game TEXT NOT NULL,
        deskripsi TEXT,
        rank TEXT,
        skin_hero TEXT,
        server TEXT,
        harga INTEGER NOT NULL DEFAULT 0,
        stok INTEGER NOT NULL DEFAULT 0,
        garansi TEXT,
        gambar TEXT,
        dibuat_pada TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE convert_saldo (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        judul TEXT NOT NULL,
        info_rate TEXT,
        minimal TEXT,
        catatan TEXT
    )");

    $pdo->exec("CREATE TABLE jasa_balikin (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        judul TEXT NOT NULL,
        proses_kerja TEXT,
        harga TEXT,
        garansi TEXT,
        catatan TEXT
    )");

    $pdo->exec("CREATE TABLE testimoni (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        pesan TEXT NOT NULL,
        rating INTEGER DEFAULT 5,
        dibuat_pada TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE faq (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        pertanyaan TEXT NOT NULL,
        jawaban TEXT NOT NULL
    )");

    $pdo->exec("CREATE TABLE pesanan (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        jenis TEXT NOT NULL,
        keterangan TEXT NOT NULL,
        nama_pelanggan TEXT,
        status TEXT NOT NULL DEFAULT 'Konfirmasi',
        dibuat_pada TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    // ---- Seed admin default ----
    $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)")
        ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);

    // ---- Seed contoh produk Aplikasi Premium ----
    $premium = [
        ['NP001', 'Netflix Premium 1 Bulan', 'Akun sharing 1 profil, kualitas Ultra HD 4K.', '1 Bulan', 'Login akun / Sharing profil', 25000, 10, 'Garansi full 30 hari'],
        ['SP002', 'Spotify Premium 1 Bulan', 'Upgrade akun sendiri / family plan.', '1 Bulan', 'Invite Family / Upgrade akun sendiri', 15000, 15, 'Garansi full 30 hari'],
        ['CN003', 'Canva Pro 1 Bulan', 'Akses semua fitur premium Canva.', '1 Bulan', 'Invite email', 10000, 20, 'Garansi selama masa aktif'],
    ];
    $stmt = $pdo->prepare("INSERT INTO aplikasi_premium (kode,nama,deskripsi,durasi,metode_login,harga,stok,garansi) VALUES (?,?,?,?,?,?,?,?)");
    foreach ($premium as $p) { $stmt->execute($p); }

    // ---- Seed contoh Akun Game ----
    $game = [
        ['AG001', 'Mobile Legends', 'Akun Mythic, koleksi skin lengkap.', 'Mythic', '50+ Skin Epic/Legend', 'Asia', 350000, 3, 'Garansi 3x24 jam'],
        ['AG002', 'Free Fire', 'Akun full skin bundle + koleksi senjata.', 'Grandmaster', 'Bundle lengkap', 'Indonesia', 200000, 5, 'Garansi 3x24 jam'],
        ['AG003', 'Genshin Impact', 'AR 55, banyak karakter 5 bintang.', 'AR 55', '10+ Karakter 5★', 'Asia', 500000, 2, 'Garansi 3x24 jam'],
    ];
    $stmt = $pdo->prepare("INSERT INTO akun_game (kode,nama_game,deskripsi,rank,skin_hero,server,harga,stok,garansi) VALUES (?,?,?,?,?,?,?,?,?)");
    foreach ($game as $g) { $stmt->execute($g); }

    // ---- Seed Convert Saldo ----
    $pdo->prepare("INSERT INTO convert_saldo (judul, info_rate, minimal, catatan) VALUES (?,?,?,?)")
        ->execute(['Convert Saldo DANA / OVO / GoPay / ShopeePay', 'Rate mengikuti update harian, chat admin untuk rate terbaru', 'Minimal convert Rp 20.000', 'Proses 5-15 menit setelah pembayaran dikonfirmasi']);

    // ---- Seed Jasa Balikin Akun ----
    $pdo->prepare("INSERT INTO jasa_balikin (judul, proses_kerja, harga, garansi, catatan) VALUES (?,?,?,?,?)")
        ->execute(['Jasa Balikin Akun Game / Sosmed', 'Kirim detail akun & bukti kepemilikan ke admin, proses pengecekan dan pemulihan akun', 'Mulai Rp 50.000 (tergantung tingkat kesulitan)', 'Garansi uang kembali jika gagal', 'Proses 1-3 hari kerja tergantung kasus']);

    // ---- Seed testimoni ----
    $t = [
        ['Rizky A.', 'Prosesnya cepat banget, order Netflix langsung dikirim kurang dari 5 menit!', 5],
        ['Dewi S.', 'Akun ML nya sesuai deskripsi, adminnya juga ramah dan fast respon.', 5],
        ['Fajar P.', 'Convert saldo aman dan ratenya bersaing dibanding tempat lain.', 4],
    ];
    $stmt = $pdo->prepare("INSERT INTO testimoni (nama, pesan, rating) VALUES (?,?,?)");
    foreach ($t as $x) { $stmt->execute($x); }

    // ---- Seed FAQ ----
    $f = [
        ['Bagaimana cara order?', 'Pilih produk/layanan yang diinginkan, klik tombol ORDER, kamu akan diarahkan ke WhatsApp dengan template chat otomatis. Tinggal kirim dan tunggu balasan admin.'],
        ['Apakah ada garansi?', 'Ya, setiap produk dan layanan memiliki garansi sesuai keterangan pada masing-masing halaman detail produk.'],
        ['Metode pembayaran apa saja?', 'Pembayaran mengikuti instruksi yang diberikan admin melalui chat WhatsApp setelah order dikonfirmasi.'],
        ['Berapa lama proses pengiriman?', 'Untuk aplikasi premium & akun game biasanya instant setelah pembayaran. Untuk jasa balikin akun & convert saldo mengikuti keterangan pada halaman layanan.'],
    ];
    $stmt = $pdo->prepare("INSERT INTO faq (pertanyaan, jawaban) VALUES (?,?)");
    foreach ($f as $x) { $stmt->execute($x); }

    // ---- Seed contoh arsip pesanan ----
    $pdo->prepare("INSERT INTO pesanan (jenis, keterangan, nama_pelanggan, status) VALUES (?,?,?,?)")
        ->execute(['Aplikasi Premium', 'Netflix 1 Bulan kode NP001', 'Pelanggan Contoh', 'Selesai']);
}

// ================= FUNGSI BANTU =================
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Bangun link WhatsApp dengan template chat otomatis sesuai jenis produk.
 * Ini mengikuti bagian flowchart "Template chat otomatis terkirim sesuai produk yang dipilih"
 */
function link_whatsapp($pesan) {
    return 'https://wa.me/' . NOMOR_WA . '?text=' . rawurlencode($pesan);
}

function url($path) {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Kembalikan URL gambar produk. Jika produk belum punya foto (kolom "gambar" kosong),
 * kembalikan null supaya halaman bisa fallback ke ikon emoji seperti sebelumnya.
 */
function gambar_url($namaFile) {
    if (empty($namaFile)) return null;
    return url(UPLOAD_URL . ltrim($namaFile, '/'));
}

/**
 * Proses upload foto produk dari form admin (dipakai di admin/aplikasi_premium.php & admin/akun_game.php).
 * $fieldName = nama input file, $fotoLama = nama file lama (untuk dihapus jika diganti / untuk dipertahankan jika tidak upload baru).
 * Return: nama file baru (string) jika ada upload baru, atau $fotoLama jika tidak ada upload baru, atau null jika error.
 */
function proses_upload_foto($fieldName, $fotoLama = null) {
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $fotoLama; // tidak ada file baru diupload, pertahankan foto lama
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $fotoLama; // upload gagal, jangan ubah foto lama
    }

    $izinkanTipe = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($izinkanTipe[$mime])) {
        return $fotoLama; // bukan gambar yang valid
    }
    if ($file['size'] > 3 * 1024 * 1024) { // maksimal 3MB
        return $fotoLama;
    }

    $ext = $izinkanTipe[$mime];
    $namaBaru = 'produk_' . uniqid() . '_' . time() . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $namaBaru)) {
        // hapus foto lama supaya tidak menumpuk file sampah
        if ($fotoLama && file_exists(UPLOAD_DIR . $fotoLama)) {
            @unlink(UPLOAD_DIR . $fotoLama);
        }
        return $namaBaru;
    }
    return $fotoLama;
}
