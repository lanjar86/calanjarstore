<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($judul) ? esc($judul) . ' - ' : '' ?><?= esc(nama_toko()) ?></title>
<link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header class="navbar">
  <div class="navbar-inner">
    <a href="<?= base_url() ?>" class="brand">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc(nama_toko()) ?>" class="logo">
      <span class="brand-text">Calanjar<span>Store</span></span>
    </a>
    <button class="nav-toggle" aria-label="Buka menu" onclick="document.getElementById('mainNav').classList.toggle('open'); this.classList.toggle('is-active')">
      <span></span><span></span><span></span>
    </button>
    <nav id="mainNav">
      <a href="<?= base_url() ?>"<?= ($halamanAktif ?? '') === 'beranda' ? ' class="active"' : '' ?>>Beranda</a>
      <a href="<?= base_url('aplikasi-premium') ?>">Aplikasi Premium</a>
      <a href="<?= base_url('akun-game') ?>">Akun Game</a>
      <a href="<?= base_url('convert-saldo') ?>">Convert Saldo</a>
      <a href="<?= base_url('jasa-balikin-akun') ?>">Jasa Balikin Akun</a>
      <a href="<?= base_url('cara-order') ?>">Cara Order</a>
      <a href="<?= base_url('testimoni') ?>">Testimoni</a>
      <a href="<?= base_url('faq') ?>">FAQ</a>
      <a href="<?= base_url('garansi') ?>">Garansi</a>
      <a href="<?= base_url('admin/login') ?>" class="nav-admin-link">🔐 Login Admin</a>
    </nav>
  </div>
</header>

<?= $this->renderSection('content') ?>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col footer-about">
        <div class="brand" style="display:flex;align-items:center;gap:10px;">
          <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc(nama_toko()) ?>" style="width:30px;height:30px;object-fit:contain;">
          <span class="brand-text">Calanjar Store</span>
        </div>
        <p class="footer-desc">Toko online terpercaya untuk aplikasi premium, akun game, convert saldo e-wallet, dan jasa balikin akun. Proses cepat, aman, dan bergaransi — order tinggal klik, langsung terhubung ke WhatsApp admin.</p>
      </div>

      <div class="footer-col">
        <h4>Menu</h4>
        <a href="<?= base_url() ?>">Beranda</a>
        <a href="<?= base_url('aplikasi-premium') ?>">Aplikasi Premium</a>
        <a href="<?= base_url('akun-game') ?>">Akun Game</a>
        <a href="<?= base_url('convert-saldo') ?>">Convert Saldo</a>
        <a href="<?= base_url('jasa-balikin-akun') ?>">Jasa Balikin Akun</a>
      </div>

      <div class="footer-col">
        <h4>Bantuan</h4>
        <a href="<?= base_url('cara-order') ?>">Cara Order</a>
        <a href="<?= base_url('testimoni') ?>">Testimoni</a>
        <a href="<?= base_url('faq') ?>">FAQ</a>
        <a href="<?= base_url('garansi') ?>">Garansi</a>
      </div>

      <div class="footer-col">
        <h4>Hubungi Kami</h4>
        <p class="footer-desc">Ada pertanyaan seputar produk atau pesanan? Chat admin kami, respon cepat setiap hari.</p>
        <a href="<?= link_whatsapp('Halo bang, saya mau tanya-tanya tentang Calanjar Store') ?>" target="_blank" class="btn btn-wa btn-sm" style="display:inline-block;margin-top:6px;">💬 Chat WhatsApp</a>
      </div>
    </div>

    <div class="copy">&copy; <?= date('Y') ?> Calanjar Store. Semua hak dilindungi.</div>
  </div>
</footer>

<a href="<?= link_whatsapp('Halo bang, saya mau tanya-tanya tentang Calanjar Store') ?>" target="_blank" class="wa-float" title="Chat WhatsApp">💬</a>

</body>
</html>
