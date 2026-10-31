<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / Testimoni</div>
    <div class="section-title"><h2>⭐ Testimoni Customer</h2><p>Kepercayaan pelanggan Calanjar Store</p></div>

    <?php if (empty($testi)): ?>
      <p style="text-align:center;color:#6a7191;">Belum ada testimoni.</p>
    <?php else: ?>
    <div class="produk-grid">
      <?php foreach ($testi as $t): ?>
      <div class="testi-card">
        <div class="stars"><?= str_repeat('★', (int)$t['rating']) . str_repeat('☆', 5 - (int)$t['rating']) ?></div>
        <p style="color:#5a6280;font-size:.92rem;">"<?= esc($t['pesan']) ?>"</p>
        <div class="nama">— <?= esc($t['nama']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
