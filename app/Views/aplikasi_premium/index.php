<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / Aplikasi Premium</div>
    <div class="section-title">
      <h2>👑 Daftar Aplikasi Premium</h2>
      <p>Pilih salah satu produk di bawah ini</p>
    </div>

    <?php if (empty($produk)): ?>
      <p style="text-align:center;color:#6a7191;">Belum ada produk tersedia saat ini.</p>
    <?php else: ?>
    <div class="produk-grid">
      <?php foreach ($produk as $p): $tersedia = $p['stok'] > 0; ?>
      <div class="card">
        <div class="card-img"><?php if (gambar_url($p['gambar'])): ?><img src="<?= esc(gambar_url($p['gambar'])) ?>" alt="<?= esc($p['nama']) ?>"><?php else: ?>👑<?php endif; ?></div>
        <div class="card-body">
          <h3><?= esc($p['nama']) ?></h3>
          <p class="desc"><?= esc(mb_strimwidth($p['deskripsi'], 0, 90, '...')) ?></p>
          <div class="harga"><?= rupiah($p['harga']) ?></div>
          <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA' : 'STOK HABIS' ?></span>
          <a href="<?= base_url('aplikasi-premium/' . $p['id']) ?>" class="btn btn-primary btn-block">Lihat Detail</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
