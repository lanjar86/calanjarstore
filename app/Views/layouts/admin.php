<?php $halamanAktif = $halamanAktif ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($judul) ? esc($judul) . ' - ' : '' ?>Admin <?= esc(nama_toko()) ?></title>
<link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="admin-mobile-topbar">
  <div class="brand">
    <img src="<?= base_url('assets/img/logo.png') ?>" alt="logo" style="width:26px;height:26px;object-fit:contain;">
    <span class="brand-text">Calanjar Admin</span>
  </div>
  <button type="button" class="admin-menu-btn" aria-label="Buka menu admin" onclick="document.getElementById('adminSidebar').classList.add('open'); document.getElementById('adminOverlay').classList.add('open')">☰</button>
</div>
<div class="admin-wrap">
  <div id="adminOverlay" class="admin-overlay" onclick="document.getElementById('adminSidebar').classList.remove('open'); this.classList.remove('open')"></div>
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="brand">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="logo" style="width:30px;height:30px;object-fit:contain;">
      <span class="brand-text" style="margin-left:8px;">Calanjar Admin</span>
    </div>
    <a href="<?= base_url('admin/dashboard') ?>" class="<?= $halamanAktif === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="<?= base_url('admin/aplikasi-premium') ?>" class="<?= $halamanAktif === 'premium' ? 'active' : '' ?>">👑 Aplikasi Premium</a>
    <a href="<?= base_url('admin/akun-game') ?>" class="<?= $halamanAktif === 'game' ? 'active' : '' ?>">🎮 Akun Game</a>
    <a href="<?= base_url('admin/convert-saldo') ?>" class="<?= $halamanAktif === 'saldo' ? 'active' : '' ?>">🔄 Convert Saldo</a>
    <a href="<?= base_url('admin/jasa-balikin') ?>" class="<?= $halamanAktif === 'jasa' ? 'active' : '' ?>">✅ Jasa Balikin Akun</a>
    <a href="<?= base_url('admin/pesanan') ?>" class="<?= $halamanAktif === 'pesanan' ? 'active' : '' ?>">📦 Pesanan</a>
    <a href="<?= base_url('admin/tes-telegram') ?>" class="<?= $halamanAktif === 'telegram' ? 'active' : '' ?>">🔔 Tes Telegram</a>
    <a href="<?= base_url() ?>" target="_blank">🌐 Lihat Website</a>
    <a href="<?= base_url('admin/logout') ?>">🚪 Logout</a>
  </aside>
  <main class="admin-main">
<?= $this->renderSection('content') ?>
  </main>
</div>
</body>
</html>
