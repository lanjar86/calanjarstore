<?php
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT *, rank_akun AS `rank` FROM akun_game WHERE id = ?");
$stmt->execute([$id]);
$g = $stmt->fetch();

if (!$g) {
    header('Location: ' . url('akun-game.php'));
    exit;
}

$judulHalaman = $g['nama_game'];
require_once __DIR__ . '/includes/header.php';
$tersedia = $g['stok'] > 0;
?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / <a href="<?= url('akun-game.php') ?>">Akun Game</a> / <?= e($g['nama_game']) ?></div>

    <div class="detail-wrap">
      <div class="detail-img"><?php if (gambar_url($g['gambar'])): ?><img src="<?= e(gambar_url($g['gambar'])) ?>" alt="<?= e($g['nama_game']) ?>"><?php else: ?>🎮<?php endif; ?></div>
      <div>
        <h1 style="margin:0 0 10px;color:var(--navy);"><?= e($g['nama_game']) ?></h1>
        <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA (' . $g['stok'] . ')' : 'STOK HABIS' ?></span>
        <p style="margin:14px 0;color:#5a6280;"><?= nl2br(e($g['deskripsi'])) ?></p>

        <table class="spec-table">
          <tr><td>Kode Akun</td><td><b><?= e($g['kode']) ?></b></td></tr>
          <tr><td>Rank</td><td><?= e($g['rank']) ?></td></tr>
          <tr><td>Skin / Hero</td><td><?= e($g['skin_hero']) ?></td></tr>
          <tr><td>Server</td><td><?= e($g['server']) ?></td></tr>
          <tr><td>Garansi</td><td><?= e($g['garansi']) ?></td></tr>
        </table>

        <div class="harga" style="font-size:1.4rem;margin:14px 0;"><?= rupiah($g['harga']) ?></div>

        <?php if ($tersedia): ?>
          <a href="<?= url('order.php?tipe=game&id=' . $g['id']) ?>" class="btn btn-order btn-block">🛒 Klik Tombol ORDER</a>
        <?php else: ?>
          <button class="btn btn-disabled btn-block" disabled>STOK HABIS</button>
          <a href="<?= url('akun-game.php') ?>" class="btn btn-outline btn-block" style="margin-top:10px;">Kembali ke Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
