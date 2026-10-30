<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $pdo->prepare("UPDATE jasa_balikin SET judul=?, proses_kerja=?, harga=?, garansi=?, catatan=? WHERE id=?")
        ->execute([trim($_POST['judul']), trim($_POST['proses_kerja']), trim($_POST['harga']), trim($_POST['garansi']), trim($_POST['catatan']), $id]);
    header('Location: ' . url('admin/jasa_balikin.php?pesan=tersimpan'));
    exit;
}

$data = $pdo->query("SELECT * FROM jasa_balikin ORDER BY id DESC")->fetchAll();

$judulHalaman = 'Jasa Balikin Akun';
$halamanAktif = 'jasa';
require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="admin-topbar"><h1>✅ Kelola Jasa Balikin Akun</h1></div>
<?php if (isset($_GET['pesan'])): ?><div class="alert alert-success">Berhasil disimpan.</div><?php endif; ?>

<?php foreach ($data as $l): ?>
<div class="admin-card">
  <form method="post">
    <input type="hidden" name="id" value="<?= $l['id'] ?>">
    <div class="form-group"><label>Judul</label><input type="text" name="judul" value="<?= e($l['judul']) ?>"></div>
    <div class="form-group"><label>Proses Kerja</label><textarea name="proses_kerja" rows="2"><?= e($l['proses_kerja']) ?></textarea></div>
    <div class="form-group"><label>Harga</label><input type="text" name="harga" value="<?= e($l['harga']) ?>"></div>
    <div class="form-group"><label>Garansi</label><input type="text" name="garansi" value="<?= e($l['garansi']) ?>"></div>
    <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2"><?= e($l['catatan']) ?></textarea></div>
    <button type="submit" class="btn btn-order">💾 Simpan</button>
  </form>
</div>
<?php endforeach; ?>
<?php if (empty($data)): ?><p style="color:var(--muted);">Belum ada data.</p><?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
