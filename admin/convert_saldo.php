<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $pdo->prepare("UPDATE convert_saldo SET judul=?, info_rate=?, minimal=?, catatan=? WHERE id=?")
        ->execute([trim($_POST['judul']), trim($_POST['info_rate']), trim($_POST['minimal']), trim($_POST['catatan']), $id]);
    header('Location: ' . url('admin/convert_saldo.php?pesan=tersimpan'));
    exit;
}

$data = $pdo->query("SELECT * FROM convert_saldo ORDER BY id DESC")->fetchAll();

$judulHalaman = 'Convert Saldo';
$halamanAktif = 'saldo';
require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="admin-topbar"><h1>🔄 Kelola Convert Saldo</h1></div>
<?php if (isset($_GET['pesan'])): ?><div class="alert alert-success">Berhasil disimpan.</div><?php endif; ?>

<?php foreach ($data as $l): ?>
<div class="admin-card">
  <form method="post">
    <input type="hidden" name="id" value="<?= $l['id'] ?>">
    <div class="form-group"><label>Judul</label><input type="text" name="judul" value="<?= e($l['judul']) ?>"></div>
    <div class="form-group"><label>Info Rate</label><textarea name="info_rate" rows="2"><?= e($l['info_rate']) ?></textarea></div>
    <div class="form-group"><label>Minimal Convert</label><input type="text" name="minimal" value="<?= e($l['minimal']) ?>"></div>
    <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2"><?= e($l['catatan']) ?></textarea></div>
    <button type="submit" class="btn btn-order">💾 Simpan</button>
  </form>
</div>
<?php endforeach; ?>
<?php if (empty($data)): ?><p style="color:var(--muted);">Belum ada data.</p><?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
