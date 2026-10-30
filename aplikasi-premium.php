<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Aplikasi Premium';
require_once __DIR__ . '/includes/header.php';

$produk = $pdo->query("SELECT * FROM aplikasi_premium ORDER BY id DESC")->fetchAll();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Aplikasi Premium</div>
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
        <div class="card-img"><?php if (gambar_url($p['gambar'])): ?><img src="<?= e(gambar_url($p['gambar'])) ?>" alt="<?= e($p['nama']) ?>"><?php else: ?>👑<?php endif; ?></div>
        <div class="card-body">
          <h3><?= e($p['nama']) ?></h3>
          <p class="desc"><?= e(mb_strimwidth($p['deskripsi'], 0, 90, '...')) ?></p>
          <div class="harga"><?= rupiah($p['harga']) ?></div>
          <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA' : 'STOK HABIS' ?></span>
          <a href="<?= url('aplikasi-premium-detail.php?id=' . $p['id']) ?>" class="btn btn-primary btn-block">Lihat Detail</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
