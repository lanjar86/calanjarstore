<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Jasa Balikin Akun';
require_once __DIR__ . '/includes/header.php';

$layanan = $pdo->query("SELECT * FROM jasa_balikin ORDER BY id DESC")->fetchAll();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Jasa Balikin Akun</div>
    <div class="section-title">
      <h2>✅ Jasa Balikin Akun</h2>
      <p>Info layanan, proses kerja, harga, dan garansi</p>
    </div>

    <?php if (empty($layanan)): ?>
      <p style="text-align:center;color:#6a7191;">Layanan belum tersedia saat ini.</p>
    <?php else: foreach ($layanan as $l): ?>
    <div class="layanan-box" style="margin-bottom:22px;">
      <h3 style="color:var(--navy);margin-top:0;"><?= e($l['judul']) ?></h3>
      <div class="info-item"><b>Proses Kerja</b><?= nl2br(e($l['proses_kerja'])) ?></div>
      <div class="info-item"><b>Harga</b><?= nl2br(e($l['harga'])) ?></div>
      <div class="info-item"><b>Garansi</b><?= nl2br(e($l['garansi'])) ?></div>
      <div class="info-item"><b>Catatan</b><?= nl2br(e($l['catatan'])) ?></div>
      <a href="<?= url('order.php?tipe=jasa&id=' . $l['id']) ?>" class="btn btn-order btn-block" style="margin-top:16px;">🛒 Klik Tombol ORDER</a>
    </div>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
