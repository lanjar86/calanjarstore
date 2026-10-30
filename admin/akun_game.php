<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';

$aksi = $_GET['aksi'] ?? 'list';

// ---- HAPUS ----
if ($aksi === 'hapus' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT gambar FROM akun_game WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['gambar'] && file_exists(UPLOAD_DIR . $row['gambar'])) { @unlink(UPLOAD_DIR . $row['gambar']); }
    $pdo->prepare("DELETE FROM akun_game WHERE id = ?")->execute([$id]);
    header('Location: ' . url('admin/akun_game.php?pesan=terhapus'));
    exit;
}

// ---- SIMPAN (TAMBAH / NGEDIT) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $kode = trim($_POST['kode'] ?? '');
    $nama_game = trim($_POST['nama_game'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $rank = trim($_POST['rank'] ?? '');
    $skin_hero = trim($_POST['skin_hero'] ?? '');
    $server = trim($_POST['server'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $garansi = trim($_POST['garansi'] ?? '');
    $fotoLama = trim($_POST['foto_lama'] ?? '');

    $namaFoto = proses_upload_foto('gambar', $fotoLama ?: null);

    if ($id > 0) {
        $pdo->prepare("UPDATE akun_game SET kode=?, nama_game=?, deskripsi=?, rank_akun=?, skin_hero=?, server=?, harga=?, stok=?, garansi=?, gambar=? WHERE id=?")
            ->execute([$kode, $nama_game, $deskripsi, $rank, $skin_hero, $server, $harga, $stok, $garansi, $namaFoto, $id]);
    } else {
        $pdo->prepare("INSERT INTO akun_game (kode, nama_game, deskripsi, rank_akun, skin_hero, server, harga, stok, garansi, gambar) VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute([$kode, $nama_game, $deskripsi, $rank, $skin_hero, $server, $harga, $stok, $garansi, $namaFoto]);
    }
    header('Location: ' . url('admin/akun_game.php?pesan=tersimpan'));
    exit;
}

// ---- AMBIL DATA UNTUK FORM EDIT ----
$editData = null;
if ($aksi === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT *, rank_akun AS `rank` FROM akun_game WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editData = $stmt->fetch();
}

$produk = $pdo->query("SELECT *, rank_akun AS `rank` FROM akun_game ORDER BY id DESC")->fetchAll();

$judulHalaman = 'Akun Game';
$halamanAktif = 'game';
require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="admin-topbar">
  <h1>🎮 Kelola Akun Game</h1>
</div>

<?php if (isset($_GET['pesan'])): ?>
  <div class="alert alert-success">
    <?= $_GET['pesan'] === 'terhapus' ? 'Akun berhasil dihapus.' : 'Akun berhasil disimpan.' ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);"><?= $editData ? 'Edit Akun' : 'Tambah Akun Baru' ?></h3>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">
    <input type="hidden" name="foto_lama" value="<?= e($editData['gambar'] ?? '') ?>">

    <div class="form-row">
      <div class="form-group"><label>Kode Akun</label><input type="text" name="kode" value="<?= e($editData['kode'] ?? '') ?>" required></div>
      <div class="form-group"><label>Nama Game</label><input type="text" name="nama_game" value="<?= e($editData['nama_game'] ?? '') ?>" required></div>
    </div>
    <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3"><?= e($editData['deskripsi'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Rank</label><input type="text" name="rank" value="<?= e($editData['rank'] ?? '') ?>"></div>
      <div class="form-group"><label>Server</label><input type="text" name="server" value="<?= e($editData['server'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>Skin / Hero</label><input type="text" name="skin_hero" value="<?= e($editData['skin_hero'] ?? '') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" value="<?= e($editData['harga'] ?? 0) ?>" required></div>
      <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?= e($editData['stok'] ?? 0) ?>" required></div>
    </div>
    <div class="form-group"><label>Garansi</label><input type="text" name="garansi" value="<?= e($editData['garansi'] ?? '') ?>"></div>

    <div class="form-group">
      <label>Foto Akun</label>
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
    <?php if ($editData): ?><a href="<?= url('admin/akun_game.php') ?>" class="btn btn-outline">Batal</a><?php endif; ?>
  </form>
</div>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);">Daftar Akun</h3>
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>Foto</th><th>Kode</th><th>Game</th><th>Rank</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($produk as $g): ?>
    <tr>
      <td><?php if (gambar_url($g['gambar'])): ?><img src="<?= e(gambar_url($g['gambar'])) ?>" class="thumb"><?php else: ?>🎮<?php endif; ?></td>
      <td><?= e($g['kode']) ?></td>
      <td><?= e($g['nama_game']) ?></td>
      <td><?= e($g['rank']) ?></td>
      <td><?= rupiah($g['harga']) ?></td>
      <td><?= $g['stok'] ?></td>
      <td>
        <a href="<?= url('admin/akun_game.php?aksi=edit&id=' . $g['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
        <a href="<?= url('admin/akun_game.php?aksi=hapus&id=' . $g['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus akun ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($produk)): ?><tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada akun.</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
