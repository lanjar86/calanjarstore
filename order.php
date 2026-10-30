<?php
require_once __DIR__ . '/config.php';

$tipe = $_GET['tipe'] ?? '';
$id = (int)($_GET['id'] ?? 0);
$pesan = '';
$namaItem = '';

switch ($tipe) {
    case 'premium':
        $stmt = $pdo->prepare("SELECT * FROM aplikasi_premium WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if (!$item || $item['stok'] <= 0) { header('Location: ' . url('aplikasi-premium.php')); exit; }
        $namaItem = $item['nama'];
        // Contoh Aplikasi Premium: "bang mau order aplikasi premium Netflix 1 Bulan kode NP001"
        $pesan = "bang mau order aplikasi premium {$item['nama']} kode {$item['kode']}";
        break;

    case 'game':
        $stmt = $pdo->prepare("SELECT * FROM akun_game WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if (!$item || $item['stok'] <= 0) { header('Location: ' . url('akun-game.php')); exit; }
        $namaItem = $item['nama_game'];
        // Contoh Akun Game: "bang mau order akun stok AG001"
        $pesan = "bang mau order akun {$item['nama_game']} stok {$item['kode']}";
        break;

    case 'saldo':
        $stmt = $pdo->prepare("SELECT * FROM convert_saldo WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if (!$item) { header('Location: ' . url('convert-saldo.php')); exit; }
        $namaItem = $item['judul'];
        // Contoh Convert Saldo: "bang mau order convert saldo ____ ke ____ jumlah ____"
        $pesan = "bang mau order convert saldo ____ ke ____ jumlah ____";
        break;

    case 'jasa':
        $stmt = $pdo->prepare("SELECT * FROM jasa_balikin WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if (!$item) { header('Location: ' . url('jasa-balikin-akun.php')); exit; }
        $namaItem = $item['judul'];
        // Contoh Jasa Balikin Akun: "bang mau order jasa balikin akun ____"
        $pesan = "bang mau order jasa balikin akun ____";
        break;

    default:
        header('Location: ' . url('index.php'));
        exit;
}

// Catat pesanan masuk ke arsip (nanti dikelola admin di menu Pesanan Masuk -> Proses -> Arsip)
$pdo->prepare("INSERT INTO pesanan (jenis, keterangan, status) VALUES (?,?,?)")
    ->execute([$tipe, $namaItem, 'Konfirmasi']);

$judulHalaman = 'Diarahkan ke WhatsApp';
$linkWA = link_whatsapp($pesan);
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container" style="max-width:560px;">
    <div class="layanan-box" style="text-align:center;">
      <div style="font-size:2.6rem;margin-bottom:10px;">💬</div>
      <h2 style="color:var(--navy);margin:0 0 8px;">Diarahkan ke WhatsApp</h2>
      <p style="color:#6a7191;">Kamu akan diarahkan ke WhatsApp admin dengan template chat otomatis untuk:</p>
      <p style="font-weight:700;color:var(--navy);"><?= e($namaItem) ?></p>

      <div style="background:var(--abu);border-radius:10px;padding:14px;text-align:left;font-size:.88rem;color:#3c4260;margin:16px 0;">
        "<?= e($pesan) ?>"
      </div>

      <a href="<?= e($linkWA) ?>" target="_blank" class="btn btn-wa btn-block">💬 Lanjutkan ke WhatsApp</a>
      <p style="font-size:.8rem;color:#9096ab;margin-top:14px;">Tidak otomatis terbuka? Klik tombol di atas. Setelah chat terkirim, tunggu balasan admin untuk konfirmasi &amp; instruksi pembayaran.</p>
    </div>
  </div>
</section>

<script>
  // Auto redirect ke WhatsApp setelah 1.2 detik
  setTimeout(function () {
    window.location.href = "<?= $linkWA ?>";
  }, 1200);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
