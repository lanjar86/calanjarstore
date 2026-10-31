<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar">
  <h1>🎮 Kelola Akun Game</h1>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('galat')): ?>
  <div class="alert alert-error"><?= esc(session()->getFlashdata('galat')) ?></div>
<?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);"><?= $editData ? 'Edit Akun' : 'Tambah Akun Baru' ?></h3>
  <form method="post" action="<?= base_url('admin/akun-game/simpan') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">
    <input type="hidden" name="foto_lama" value="<?= esc($editData['gambar'] ?? '') ?>">

    <div class="form-row">
      <div class="form-group"><label>Kode Akun</label><input type="text" name="kode" value="<?= esc($editData['kode'] ?? '') ?>" required></div>
      <div class="form-group"><label>Nama Game</label><input type="text" name="nama_game" value="<?= esc($editData['nama_game'] ?? '') ?>" required></div>
    </div>
    <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3"><?= esc($editData['deskripsi'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Rank</label><input type="text" name="rank" value="<?= esc($editData['rank_akun'] ?? '') ?>"></div>
      <div class="form-group"><label>Server</label><input type="text" name="server" value="<?= esc($editData['server'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>Skin / Hero</label><input type="text" name="skin_hero" value="<?= esc($editData['skin_hero'] ?? '') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" value="<?= esc($editData['harga'] ?? 0) ?>" required></div>
      <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?= esc($editData['stok'] ?? 0) ?>" required></div>
    </div>
    <div class="form-group"><label>Garansi</label><input type="text" name="garansi" value="<?= esc($editData['garansi'] ?? '') ?>"></div>

    <div class="form-group">
      <label>Foto Akun</label>
      <?php if (!empty($editData['gambar']) && gambar_url($editData['gambar'])): ?>
        <div class="current-photo">
          <img src="<?= esc(gambar_url($editData['gambar'])) ?>" alt="foto saat ini">
          <span style="font-size:.8rem;color:var(--muted);">Foto saat ini. Upload file baru untuk mengganti.</span>
        </div>
      <?php endif; ?>
      <input type="file" name="gambar" accept="image/png, image/jpeg, image/webp, image/gif">
      <small style="color:var(--muted);">Format JPG/PNG/WEBP/GIF, maks 3MB. Kosongkan jika tidak ingin mengganti foto.</small>
    </div>

    <button type="submit" class="btn btn-order">💾 Simpan</button>
    <?php if ($editData): ?><a href="<?= base_url('admin/akun-game') ?>" class="btn btn-outline">Batal</a><?php endif; ?>
  </form>
</div>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);">Daftar Akun</h3>
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>Foto</th><th>Kode</th><th>Game</th><th>Rank</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($produk as $g): ?>
    <tr>
      <td><?php if (gambar_url($g['gambar'])): ?><img src="<?= esc(gambar_url($g['gambar'])) ?>" class="thumb"><?php else: ?>🎮<?php endif; ?></td>
      <td><?= esc($g['kode']) ?></td>
      <td><?= esc($g['nama_game']) ?></td>
      <td><?= esc($g['rank_akun']) ?></td>
      <td><?= rupiah($g['harga']) ?></td>
      <td><?= $g['stok'] ?></td>
      <td>
        <a href="<?= base_url('admin/akun-game/edit/' . $g['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
        <form method="post" action="<?= base_url('admin/akun-game/hapus/' . $g['id']) ?>" style="display:inline" onsubmit="return confirm('Hapus akun ini?')"><?= csrf_field() ?><button type="submit" class="btn btn-danger btn-sm">Hapus</button></form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($produk)): ?><tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada akun.</td></tr><?php endif; ?>
  </table>
  </div>
</div>
<?= $this->endSection() ?>
