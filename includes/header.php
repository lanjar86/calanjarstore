<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($judulHalaman) ? e($judulHalaman) . ' - ' : '' ?><?= NAMA_TOKO ?></title>
<link rel="icon" href="<?= url('assets/img/logo.png') ?>">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>

<header class="navbar">
  <div class="navbar-inner">
    <a href="<?= url('index.php') ?>" class="brand">
      <img src="<?= url('assets/img/logo.png') ?>" alt="<?= NAMA_TOKO ?>" class="logo">
      <span class="brand-text">Calanjar<span>Store</span></span>
    </a>
    <button class="nav-toggle" aria-label="Buka menu" onclick="document.getElementById('mainNav').classList.toggle('open'); this.classList.toggle('is-active')">
      <span></span><span></span><span></span>
    </button>
    <nav id="mainNav">
      <a href="<?= url('index.php') ?>"<?= ($halamanAktif ?? '') === 'beranda' ? ' class="active"' : '' ?>>Beranda</a>
      <a href="<?= url('aplikasi-premium.php') ?>">Aplikasi Premium</a>
      <a href="<?= url('akun-game.php') ?>">Akun Game</a>
      <a href="<?= url('convert-saldo.php') ?>">Convert Saldo</a>
      <a href="<?= url('jasa-balikin-akun.php') ?>">Jasa Balikin Akun</a>
      <a href="<?= url('cara-order.php') ?>">Cara Order</a>
      <a href="<?= url('testimoni.php') ?>">Testimoni</a>
      <a href="<?= url('faq.php') ?>">FAQ</a>
      <a href="<?= url('garansi.php') ?>">Garansi</a>
      <a href="<?= url('admin/login.php') ?>" class="nav-admin-link">🔐 Login Admin</a>
    </nav>
  </div>
</header>
