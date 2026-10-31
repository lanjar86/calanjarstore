<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar">
  <h1>👑 Kelola Aplikasi Premium</h1>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('galat')): ?>
  <div class="alert alert-error"><?= esc(session()->getFlashdata('galat')) ?></div>
<?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);"><?= $editData ? 'Edit Produk' : 'Tambah Produk Baru' ?></h3>
  <form method="post" action="<?= base_url('admin/aplikasi-premium/simpan') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">
    <input type="hidden" name="foto_lama" value="<?= esc($editData['gambar'] ?? '') ?>">

    <div class="form-row">
      <div class="form-group"><label>Kode Produk</label><input type="text" name="kode" value="<?= esc($editData['kode'] ?? '') ?>" required></div>
      <div class="form-group"><label>Nama Produk</label><input type="text" name="nama" value="<?= esc($editData['nama'] ?? '') ?>" required></div>
    </div>
    <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3"><?= esc($editData['deskripsi'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Durasi</label><input type="text" name="durasi" value="<?= esc($editData['durasi'] ?? '') ?>" placeholder="cth: 1 Bulan"></div>
      <div class="form-group"><label>Metode Login</label><input type="text" name="metode_login" value="<?= esc($editData['metode_login'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" value="<?= esc($editData['harga'] ?? 0) ?>" required></div>
      <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?= esc($editData['stok'] ?? 0) ?>" required></div>
    </div>
    <div class="form-group"><label>Garansi</label><input type="text" name="garansi" value="<?= esc($editData['garansi'] ?? '') ?>"></div>

    <div class="form-group">
      <label>Foto Produk</label>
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
    <?php if ($editData): ?><a href="<?= base_url('admin/aplikasi-premium') ?>" class="btn btn-outline">Batal</a><?php endif; ?>
  </form>
</div>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);">Daftar Produk</h3>
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($produk as $p): ?>
    <tr>
      <td><?php if (gambar_url($p['gambar'])): ?><img src="<?= esc(gambar_url($p['gambar'])) ?>" class="thumb"><?php else: ?>👑<?php endif; ?></td>
      <td><?= esc($p['kode']) ?></td>
      <td><?= esc($p['nama']) ?></td>
      <td><?= rupiah($p['harga']) ?></td>
      <td><?= $p['stok'] ?></td>
      <td>
        <a href="<?= base_url('admin/aplikasi-premium/edit/' . $p['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
        <form method="post" action="<?= base_url('admin/aplikasi-premium/hapus/' . $p['id']) ?>" style="display:inline" onsubmit="return confirm('Hapus produk ini?')"><?= csrf_field() ?><button type="submit" class="btn btn-danger btn-sm">Hapus</button></form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($produk)): ?><tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada produk.</td></tr><?php endif; ?>
  </table>
  </div>
</div>
<?= $this->endSection() ?>
