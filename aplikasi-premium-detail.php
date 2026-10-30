<?php
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM aplikasi_premium WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: ' . url('aplikasi-premium.php'));
    exit;
}

$judulHalaman = $p['nama'];
require_once __DIR__ . '/includes/header.php';
$tersedia = $p['stok'] > 0;
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / <a href="<?= url('aplikasi-premium.php') ?>">Aplikasi Premium</a> / <?= e($p['nama']) ?></div>

    <div class="detail-wrap">
      <div class="detail-img"><?php if (gambar_url($p['gambar'])): ?><img src="<?= e(gambar_url($p['gambar'])) ?>" alt="<?= e($p['nama']) ?>"><?php else: ?>👑<?php endif; ?></div>
      <div>
        <h1 style="margin:0 0 10px;color:var(--navy);"><?= e($p['nama']) ?></h1>
        <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA (' . $p['stok'] . ')' : 'STOK HABIS' ?></span>
        <p style="margin:14px 0;color:#5a6280;"><?= nl2br(e($p['deskripsi'])) ?></p>

        <table class="spec-table">
          <tr><td>Kode Produk</td><td><b><?= e($p['kode']) ?></b></td></tr>
          <tr><td>Durasi</td><td><?= e($p['durasi']) ?></td></tr>
          <tr><td>Metode Login</td><td><?= e($p['metode_login']) ?></td></tr>
          <tr><td>Garansi</td><td><?= e($p['garansi']) ?></td></tr>
        </table>

        <div class="harga" style="font-size:1.4rem;margin:14px 0;"><?= rupiah($p['harga']) ?></div>

        <?php if ($tersedia): ?>
          <a href="<?= url('order.php?tipe=premium&id=' . $p['id']) ?>" class="btn btn-order btn-block">🛒 Klik Tombol ORDER</a>
        <?php else: ?>
          <button class="btn btn-disabled btn-block" disabled>STOK HABIS</button>
          <a href="<?= url('aplikasi-premium.php') ?>" class="btn btn-outline btn-block" style="margin-top:10px;">Kembali ke Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
