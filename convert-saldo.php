<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Convert Saldo';
require_once __DIR__ . '/includes/header.php';

$layanan = $pdo->query("SELECT * FROM convert_saldo ORDER BY id DESC")->fetchAll();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Convert Saldo</div>
    <div class="section-title">
      <h2>🔄 Layanan Convert Saldo</h2>
      <p>Info layanan, rate, minimal convert, dan catatan</p>
    </div>

    <?php if (empty($layanan)): ?>
      <p style="text-align:center;color:#6a7191;">Layanan belum tersedia saat ini.</p>
    <?php else: foreach ($layanan as $l): ?>
    <div class="layanan-box" style="margin-bottom:22px;">
      <h3 style="color:var(--navy);margin-top:0;"><?= e($l['judul']) ?></h3>
      <div class="info-item"><b>Info Rate</b><?= nl2br(e($l['info_rate'])) ?></div>
      <div class="info-item"><b>Minimal Convert</b><?= nl2br(e($l['minimal'])) ?></div>
      <div class="info-item"><b>Catatan</b><?= nl2br(e($l['catatan'])) ?></div>
      <a href="<?= url('order.php?tipe=saldo&id=' . $l['id']) ?>" class="btn btn-order btn-block" style="margin-top:16px;">🛒 Klik Tombol ORDER</a>
    </div>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
