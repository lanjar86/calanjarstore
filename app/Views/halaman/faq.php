<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container" style="max-width:760px;">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / FAQ</div>
    <div class="section-title"><h2>❓ Pertanyaan yang Sering Ditanyakan</h2></div>

    <?php foreach ($faq as $f): ?>
    <div class="faq-item">
      <div class="faq-q" onclick="this.parentElement.classList.toggle('open')">
        <?= esc($f['pertanyaan']) ?> <span>+</span>
      </div>
      <div class="faq-a"><?= nl2br(esc($f['jawaban'])) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?= $this->endSection() ?>
