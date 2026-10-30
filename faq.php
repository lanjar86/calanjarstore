<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'FAQ';
require_once __DIR__ . '/includes/header.php';

$faq = $pdo->query("SELECT * FROM faq ORDER BY id ASC")->fetchAll();
?>
<section class="section">
  <div class="container" style="max-width:760px;">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / FAQ</div>
    <div class="section-title"><h2>❓ Pertanyaan yang Sering Ditanyakan</h2></div>

    <?php foreach ($faq as $f): ?>
    <div class="faq-item">
      <div class="faq-q" onclick="this.parentElement.classList.toggle('open')">
        <?= e($f['pertanyaan']) ?> <span>+</span>
      </div>
      <div class="faq-a"><?= nl2br(e($f['jawaban'])) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
