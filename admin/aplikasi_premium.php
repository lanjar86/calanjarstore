<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';

$aksi = $_GET['aksi'] ?? 'list';
$pesan = '';

// ---- HAPUS ----
if ($aksi === 'hapus' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT gambar FROM aplikasi_premium WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['gambar'] && file_exists(UPLOAD_DIR . $row['gambar'])) { @unlink(UPLOAD_DIR . $row['gambar']); }
    $pdo->prepare("DELETE FROM aplikasi_premium WHERE id = ?")->execute([$id]);
    header('Location: ' . url('admin/aplikasi_premium.php?pesan=terhapus'));
    exit;
}

// ---- SIMPAN (TAMBAH / EDIT) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $durasi = trim($_POST['durasi'] ?? '');
    $metode_login = trim($_POST['metode_login'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $garansi = trim($_POST['garansi'] ?? '');
    $fotoLama = trim($_POST['foto_lama'] ?? '');

    $namaFoto = proses_upload_foto('gambar', $fotoLama ?: null);

    if ($id > 0) {
        $pdo->prepare("UPDATE aplikasi_premium SET kode=?, nama=?, deskripsi=?, durasi=?, metode_login=?, harga=?, stok=?, garansi=?, gambar=? WHERE id=?")
            ->execute([$kode, $nama, $deskripsi, $durasi, $metode_login, $harga, $stok, $garansi, $namaFoto, $id]);
    } else {
        $pdo->prepare("INSERT INTO aplikasi_premium (kode, nama, deskripsi, durasi, metode_login, harga, stok, garansi, gambar) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$kode, $nama, $deskripsi, $durasi, $metode_login, $harga, $stok, $garansi, $namaFoto]);
    }
    header('Location: ' . url('admin/aplikasi_premium.php?pesan=tersimpan'));
    exit;
}

// ---- AMBIL DATA UNTUK FORM EDIT ----
$editData = null;
if ($aksi === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM aplikasi_premium WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editData = $stmt->fetch();
}

$produk = $pdo->query("SELECT * FROM aplikasi_premium ORDER BY id DESC")->fetchAll();

$judulHalaman = 'Aplikasi Premium';
$halamanAktif = 'premium';
require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="admin-topbar">
  <h1>👑 Kelola Aplikasi Premium</h1>
</div>

<?php if (isset($_GET['pesan'])): ?>
  <div class="alert alert-success">
    <?= $_GET['pesan'] === 'terhapus' ? 'Produk berhasil dihapus.' : 'Produk berhasil disimpan.' ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);"><?= $editData ? 'Edit Produk' : 'Tambah Produk Baru' ?></h3>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">
    <input type="hidden" name="foto_lama" value="<?= e($editData['gambar'] ?? '') ?>">

    <div class="form-row">
      <div class="form-group"><label>Kode Produk</label><input type="text" name="kode" value="<?= e($editData['kode'] ?? '') ?>" required></div>
      <div class="form-group"><label>Nama Produk</label><input type="text" name="nama" value="<?= e($editData['nama'] ?? '') ?>" required></div>
    </div>
    <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3"><?= e($editData['deskripsi'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Durasi</label><input type="text" name="durasi" value="<?= e($editData['durasi'] ?? '') ?>" placeholder="cth: 1 Bulan"></div>
      <div class="form-group"><label>Metode Login</label><input type="text" name="metode_login" value="<?= e($editData['metode_login'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" value="<?= e($editData['harga'] ?? 0) ?>" required></div>
      <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?= e($editData['stok'] ?? 0) ?>" required></div>
    </div>
    <div class="form-group"><label>Garansi</label><input type="text" name="garansi" value="<?= e($editData['garansi'] ?? '') ?>"></div>

    <div class="form-group">
      <label>Foto Produk</label>
      <?php if (!empty($editData['gambar']) && gambar_url($editData['gambar'])): ?>
        <div class="current-photo">
          <img src="<?= e(gambar_url($editData['gambar'])) ?>" alt="foto saat ini">
          <span style="font-size:.8rem;color:var(--muted);">Foto saat ini. Upload file baru untuk mengganti.</span>
        </div>
      <?php endif; ?>
      <input type="file" name="gambar" accept="image/png, image/jpeg, image/webp, image/gif">
      <small style="color:var(--muted);">Format JPG/PNG/WEBP/GIF, maks 3MB. Kosongkan jika tidak ingin mengganti foto.</small>
    </div>

    <button type="submit" class="btn btn-order">💾 Simpan</button>
    <?php if ($editData): ?><a href="<?= url('admin/aplikasi_premium.php') ?>" class="btn btn-outline">Batal</a><?php endif; ?>
  </form>
</div>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);">Daftar Produk</h3>
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($produk as $p): ?>
    <tr>
      <td><?php if (gambar_url($p['gambar'])): ?><img src="<?= e(gambar_url($p['gambar'])) ?>" class="thumb"><?php else: ?>👑<?php endif; ?></td>
      <td><?= e($p['kode']) ?></td>
      <td><?= e($p['nama']) ?></td>
      <td><?= rupiah($p['harga']) ?></td>
      <td><?= $p['stok'] ?></td>
      <td>
        <a href="<?= url('admin/aplikasi_premium.php?aksi=edit&id=' . $p['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
        <a href="<?= url('admin/aplikasi_premium.php?aksi=hapus&id=' . $p['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($produk)): ?><tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada produk.</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
