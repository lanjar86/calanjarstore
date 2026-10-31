<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / Akun Game</div>
    <div class="section-title">
      <h2>🎮 Daftar Akun Game</h2>
      <p>Pilih salah satu akun di bawah ini</p>
    </div>

    <?php if (empty($produk)): ?>
      <p style="text-align:center;color:#6a7191;">Belum ada akun tersedia saat ini.</p>
    <?php else: ?>
    <div class="produk-grid">
      <?php foreach ($produk as $g): $tersedia = $g['stok'] > 0; ?>
      <div class="card">
        <div class="card-img"><?php if (gambar_url($g['gambar'])): ?><img src="<?= esc(gambar_url($g['gambar'])) ?>" alt="<?= esc($g['nama_game']) ?>"><?php else: ?>🎮<?php endif; ?></div>
        <div class="card-body">
          <h3><?= esc($g['nama_game']) ?></h3>
          <p class="desc"><?= esc(mb_strimwidth($g['deskripsi'], 0, 90, '...')) ?></p>
          <div class="harga"><?= rupiah($g['harga']) ?></div>
          <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA' : 'STOK HABIS' ?></span>
          <a href="<?= base_url('akun-game/' . $g['id']) ?>" class="btn btn-primary btn-block">Lihat Detail</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
