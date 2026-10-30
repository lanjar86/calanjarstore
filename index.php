<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Beranda';
require_once __DIR__ . '/includes/header.php';

// Ambil beberapa produk unggulan untuk ditampilkan di beranda
$premium = $pdo->query("SELECT * FROM aplikasi_premium ORDER BY id DESC LIMIT 3")->fetchAll();
$game = $pdo->query("SELECT *, rank_akun AS `rank` FROM akun_game ORDER BY id DESC LIMIT 3")->fetchAll();
?>

<section class="hero">
  <div class="container">
    <div class="badge">Website Jualan Terpercaya</div>
    <h1>Selamat Datang di Calanjar Store</h1>
    <p>Aplikasi premium, akun game, convert saldo, dan jasa balikin akun — semua dalam satu tempat. Order cepat langsung lewat WhatsApp.</p>
  </div>
</section>

<div class="container">
  <div class="menu-grid" id="pilih-menu">
    <a href="<?= url('aplikasi-premium.php') ?>" class="menu-card c1">
      <div class="icon">👑</div>
      <h3>1. Aplikasi Premium</h3>
      <p>Netflix, Spotify, Canva, dan aplikasi premium lainnya</p>
    </a>
    <a href="<?= url('akun-game.php') ?>" class="menu-card c2">
      <div class="icon">🎮</div>
      <h3>2. Akun Game</h3>
      <p>Akun Mobile Legends, Free Fire, Genshin Impact, dll</p>
    </a>
    <a href="<?= url('convert-saldo.php') ?>" class="menu-card c3">
      <div class="icon">🔄</div>
      <h3>3. Convert Saldo</h3>
      <p>Convert saldo e-wallet dengan rate bersaing</p>
    </a>
    <a href="<?= url('jasa-balikin-akun.php') ?>" class="menu-card c4">
      <div class="icon">✅</div>
      <h3>4. Jasa Balikin Akun</h3>
      <p>Bantuan pemulihan akun game / sosial media</p>
    </a>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>👑 Aplikasi Premium Terbaru</h2>
      <p>Pilih salah satu produk di bawah ini</p>
    </div>
    <div class="produk-grid">
      <?php foreach ($premium as $p): $tersedia = $p['stok'] > 0; ?>
      <div class="card">
        <div class="card-img"><?php if (gambar_url($p['gambar'])): ?><img src="<?= e(gambar_url($p['gambar'])) ?>" alt="<?= e($p['nama']) ?>"><?php else: ?>👑<?php endif; ?></div>
        <div class="card-body">
          <h3><?= e($p['nama']) ?></h3>
          <p class="desc"><?= e(mb_strimwidth($p['deskripsi'], 0, 80, '...')) ?></p>
          <div class="harga"><?= rupiah($p['harga']) ?></div>
          <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA' : 'STOK HABIS' ?></span>
          <a href="<?= url('aplikasi-premium-detail.php?id=' . $p['id']) ?>" class="btn btn-primary btn-block">Lihat Detail</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:24px;">
      <a href="<?= url('aplikasi-premium.php') ?>" class="btn btn-outline">Lihat Semua Aplikasi Premium</a>
    </div>
  </div>
</section>

<section class="section" style="background:#fff;">
  <div class="container">
    <div class="section-title">
      <h2>🎮 Akun Game Terbaru</h2>
      <p>Pilih salah satu akun di bawah ini</p>
    </div>
    <div class="produk-grid">
      <?php foreach ($game as $g): $tersedia = $g['stok'] > 0; ?>
      <div class="card">
        <div class="card-img"><?php if (gambar_url($g['gambar'])): ?><img src="<?= e(gambar_url($g['gambar'])) ?>" alt="<?= e($g['nama_game']) ?>"><?php else: ?>🎮<?php endif; ?></div>
        <div class="card-body">
          <h3><?= e($g['nama_game']) ?></h3>
          <p class="desc"><?= e(mb_strimwidth($g['deskripsi'], 0, 80, '...')) ?></p>
          <div class="harga"><?= rupiah($g['harga']) ?></div>
          <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA' : 'STOK HABIS' ?></span>
          <a href="<?= url('akun-game-detail.php?id=' . $g['id']) ?>" class="btn btn-primary btn-block">Lihat Detail</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:24px;">
      <a href="<?= url('akun-game.php') ?>" class="btn btn-outline">Lihat Semua Akun Game</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Fitur Pendukung Website</h2>
    </div>
    <div class="fitur-grid">
      <a href="<?= url('cara-order.php') ?>" class="fitur-item"><div class="icon">📋</div><h4>Cara Order</h4><p>Panduan langkah order</p></a>
      <a href="<?= url('testimoni.php') ?>" class="fitur-item"><div class="icon">⭐</div><h4>Testimoni Customer</h4><p>Kepercayaan pelanggan</p></a>
      <a href="<?= url('faq.php') ?>" class="fitur-item"><div class="icon">❓</div><h4>FAQ</h4><p>Pertanyaan yang sering ditanyakan</p></a>
      <a href="<?= url('garansi.php') ?>" class="fitur-item"><div class="icon">✅</div><h4>Garansi</h4><p>Informasi garansi produk atau layanan</p></a>
      <a href="<?= url('kontak.php') ?>" class="fitur-item"><div class="icon">💬</div><h4>Kontak / WhatsApp</h4><p>Hubungi admin</p></a>
    </div>
  </div>
</section>

<section class="section" style="background:#fff;">
  <div class="container">
    <div class="section-title">
      <h2>Keunggulan Calanjar Store</h2>
    </div>
    <div class="fitur-grid">
      <div class="fitur-item"><div class="icon">🛡️</div><h4>Aman &amp; Terpercaya</h4><p>Produk bergaransi dan transaksi aman</p></div>
      <div class="fitur-item"><div class="icon">⏱️</div><h4>Proses Cepat</h4><p>Order diproses secepat mungkin</p></div>
      <div class="fitur-item"><div class="icon">💬</div><h4>Mudah Order</h4><p>Cukup klik order, langsung ke WhatsApp</p></div>
      <div class="fitur-item"><div class="icon">🎯</div><h4>Layanan Lengkap</h4><p>4 layanan dalam satu store</p></div>
      <div class="fitur-item"><div class="icon">👍</div><h4>Customer Satisfaction</h4><p>Kepuasan pelanggan prioritas utama</p></div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
