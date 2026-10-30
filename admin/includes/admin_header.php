<?php $halamanAktif = $halamanAktif ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($judulHalaman) ? e($judulHalaman) . ' - ' : '' ?>Admin <?= NAMA_TOKO ?></title>
<link rel="icon" href="<?= url('assets/img/logo.png') ?>">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<div class="admin-mobile-topbar">
  <div class="brand">
    <img src="<?= url('assets/img/logo.png') ?>" alt="logo" style="width:26px;height:26px;object-fit:contain;">
    <span class="brand-text">Calanjar Admin</span>
  </div>
  <button type="button" class="admin-menu-btn" aria-label="Buka menu admin" onclick="document.getElementById('adminSidebar').classList.add('open'); document.getElementById('adminOverlay').classList.add('open')">☰</button>
</div>
<div class="admin-wrap">
  <div id="adminOverlay" class="admin-overlay" onclick="document.getElementById('adminSidebar').classList.remove('open'); this.classList.remove('open')"></div>
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="brand">
      <img src="<?= url('assets/img/logo.png') ?>" alt="logo" style="width:30px;height:30px;object-fit:contain;">
      <span class="brand-text" style="margin-left:8px;">Calanjar Admin</span>
    </div>
    <a href="<?= url('admin/dashboard.php') ?>" class="<?= $halamanAktif === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="<?= url('admin/aplikasi_premium.php') ?>" class="<?= $halamanAktif === 'premium' ? 'active' : '' ?>">👑 Aplikasi Premium</a>
    <a href="<?= url('admin/akun_game.php') ?>" class="<?= $halamanAktif === 'game' ? 'active' : '' ?>">🎮 Akun Game</a>
    <a href="<?= url('admin/convert_saldo.php') ?>" class="<?= $halamanAktif === 'saldo' ? 'active' : '' ?>">🔄 Convert Saldo</a>
    <a href="<?= url('admin/jasa_balikin.php') ?>" class="<?= $halamanAktif === 'jasa' ? 'active' : '' ?>">✅ Jasa Balikin Akun</a>
    <a href="<?= url('admin/pesanan.php') ?>" class="<?= $halamanAktif === 'pesanan' ? 'active' : '' ?>">📦 Pesanan</a>
    <a href="<?= url('index.php') ?>" target="_blank">🌐 Lihat Website</a>
    <a href="<?= url('admin/logout.php') ?>">🚪 Logout</a>
  </aside>
  <main class="admin-main">
