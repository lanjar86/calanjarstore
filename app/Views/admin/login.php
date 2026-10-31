<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - <?= esc(nama_toko()) ?></title>
<link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-box">
    <img src="<?= base_url('assets/img/logo.png') ?>" alt="logo" class="logo">
    <h2>Login Admin<br><span style="font-size:.85rem;color:var(--muted);font-weight:400;">Calanjar Store</span></h2>
    <?php if ($error): ?><div class="alert alert-error"><?= esc($error) ?></div><?php endif; ?>
    <form method="post" action="<?= base_url('admin/login') ?>">
      <?= csrf_field() ?>
      <div class="form-group" style="text-align:left;">
        <label>Username</label>
        <input type="text" name="username" required autofocus>
      </div>
      <div class="form-group" style="text-align:left;">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-order btn-block">Masuk</button>
    </form>
    <a href="<?= base_url() ?>" class="login-back">← Kembali ke Website</a>
  </div>
</div>
</body>
</html>
