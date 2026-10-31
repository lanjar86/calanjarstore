<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar"><h1>✅ Kelola Jasa Balikin Akun</h1></div>
<?php if (session()->getFlashdata('pesan')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('galat')): ?>
  <div class="alert alert-error"><?= esc(session()->getFlashdata('galat')) ?></div>
<?php endif; ?>

<?php foreach ($data as $l): ?>
<div class="admin-card">
  <form method="post" action="<?= base_url('admin/jasa-balikin/simpan') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $l['id'] ?>">
    <div class="form-group"><label>Judul</label><input type="text" name="judul" value="<?= esc($l['judul']) ?>"></div>
    <div class="form-group"><label>Proses Kerja</label><textarea name="proses_kerja" rows="2"><?= esc($l['proses_kerja']) ?></textarea></div>
    <div class="form-group"><label>Harga</label><input type="text" name="harga" value="<?= esc($l['harga']) ?>"></div>
    <div class="form-group"><label>Garansi</label><input type="text" name="garansi" value="<?= esc($l['garansi']) ?>"></div>
    <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2"><?= esc($l['catatan']) ?></textarea></div>
    <button type="submit" class="btn btn-order">💾 Simpan</button>
  </form>
</div>
<?php endforeach; ?>
<?php if (empty($data)): ?><p style="color:var(--muted);">Belum ada data.</p><?php endif; ?>
<?= $this->endSection() ?>
