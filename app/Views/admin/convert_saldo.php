<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar"><h1>🔄 Kelola Convert Saldo</h1></div>
<?php if (session()->getFlashdata('pesan')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('galat')): ?>
  <div class="alert alert-error"><?= esc(session()->getFlashdata('galat')) ?></div>
<?php endif; ?>

<?php foreach ($data as $l): ?>
<div class="admin-card">
  <form method="post" action="<?= base_url('admin/convert-saldo/simpan') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $l['id'] ?>">
    <div class="form-group"><label>Judul</label><input type="text" name="judul" value="<?= esc($l['judul']) ?>"></div>
    <div class="form-group"><label>Info Rate</label><textarea name="info_rate" rows="2"><?= esc($l['info_rate']) ?></textarea></div>
    <div class="form-group"><label>Minimal Convert</label><input type="text" name="minimal" value="<?= esc($l['minimal']) ?>"></div>
    <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2"><?= esc($l['catatan']) ?></textarea></div>
    <button type="submit" class="btn btn-order">💾 Simpan</button>
  </form>
</div>
<?php endforeach; ?>
<?php if (empty($data)): ?><p style="color:var(--muted);">Belum ada data.</p><?php endif; ?>
<?= $this->endSection() ?>
