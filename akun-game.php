<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Akun Game';
require_once __DIR__ . '/includes/header.php';

$produk = $pdo->query("SELECT *, rank_akun AS `rank` FROM akun_game ORDER BY id DESC")->fetchAll();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Akun Game</div>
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
        <div class="card-img"><?php if (gambar_url($g['gambar'])): ?><img src="<?= e(gambar_url($g['gambar'])) ?>" alt="<?= e($g['nama_game']) ?>"><?php else: ?>🎮<?php endif; ?></div>
        <div class="card-body">
          <h3><?= e($g['nama_game']) ?></h3>
          <p class="desc"><?= e(mb_strimwidth($g['deskripsi'], 0, 90, '...')) ?></p>
          <div class="harga"><?= rupiah($g['harga']) ?></div>
          <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA' : 'STOK HABIS' ?></span>
          <a href="<?= url('akun-game-detail.php?id=' . $g['id']) ?>" class="btn btn-primary btn-block">Lihat Detail</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
