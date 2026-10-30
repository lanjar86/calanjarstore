<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Testimoni';
require_once __DIR__ . '/includes/header.php';

$testi = $pdo->query("SELECT * FROM testimoni ORDER BY id DESC")->fetchAll();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Testimoni</div>
    <div class="section-title"><h2>⭐ Testimoni Customer</h2><p>Kepercayaan pelanggan Calanjar Store</p></div>

    <?php if (empty($testi)): ?>
      <p style="text-align:center;color:#6a7191;">Belum ada testimoni.</p>
    <?php else: ?>
    <div class="produk-grid">
      <?php foreach ($testi as $t): ?>
      <div class="testi-card">
        <div class="stars"><?= str_repeat('★', (int)$t['rating']) . str_repeat('☆', 5 - (int)$t['rating']) ?></div>
        <p style="color:#5a6280;font-size:.92rem;">"<?= e($t['pesan']) ?>"</p>
        <div class="nama">— <?= e($t['nama']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
