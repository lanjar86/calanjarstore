<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar"><h1>📦 Pesanan</h1></div>

<div style="margin-bottom:16px;">
  <a href="<?= base_url('admin/pesanan?tab=masuk') ?>" class="btn <?= $tab === 'masuk' ? 'btn-order' : 'btn-outline' ?> btn-sm">Pesanan Masuk / Proses</a>
  <a href="<?= base_url('admin/pesanan?tab=arsip') ?>" class="btn <?= $tab === 'arsip' ? 'btn-order' : 'btn-outline' ?> btn-sm">Arsip (Selesai / Ditolak)</a>
</div>

<div class="admin-card">
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>#</th><th>Kode</th><th>Jenis</th><th>Keterangan</th><th>Jml</th><th>Total</th><th>Pelanggan</th><th>WhatsApp</th><th>Bukti</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
    <?php foreach ($data as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= esc($p['kode_pesanan'] ?? '') ?: '-' ?></td>
      <td><?= esc($p['jenis']) ?></td>
      <td><?= esc($p['keterangan']) ?></td>
      <td><?= !empty($p['kode_pesanan']) ? (int)$p['jumlah'] : '-' ?></td>
      <td><?= !empty($p['kode_pesanan']) ? rupiah($p['total']) : '-' ?></td>
      <td><?= esc($p['nama_pelanggan'] ?: '-') ?></td>
      <td><?php if (!empty($p['no_wa'])): ?><a href="https://wa.me/<?= esc($p['no_wa']) ?>" target="_blank" rel="noopener" style="color:var(--primary);font-weight:700;"><?= esc($p['no_wa']) ?></a><?php else: ?>-<?php endif; ?></td>
      <td><?php if (!empty($p['bukti_bayar'])): ?><a href="<?= base_url('admin/bukti/' . $p['id']) ?>" target="_blank" class="btn btn-outline btn-sm">Lihat Bukti</a><?php else: ?>-<?php endif; ?></td>
      <td><span class="badge-status <?= esc(kelas_status($p['status'])) ?>"><?= esc($p['status']) ?></span></td>
      <td><?= esc($p['dibuat_pada']) ?></td>
      <td>
        <?php if ($tab === 'masuk'): ?>
        <form method="post" action="<?= base_url('admin/pesanan/status') ?>" style="display:inline-flex;gap:6px;">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="tab" value="<?= esc($tab) ?>">
          <select name="status" data-lama="<?= esc($p['status']) ?>" onchange="if(this.value==='Lunas' && !confirm('Tandai LUNAS? Pastikan dana benar-benar sudah masuk dan sesuai total pesanan.')){this.value=this.dataset.lama;return;} this.form.submit()">
            <?php foreach ($urutanStatus as $s): ?>
              <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <?php else: ?>
          <form method="post" action="<?= base_url('admin/pesanan/hapus/' . $p['id']) ?>" style="display:inline" onsubmit="return confirm('Hapus arsip pesanan ini?')"><?= csrf_field() ?><button type="submit" class="btn btn-danger btn-sm">Hapus</button></form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($data)): ?><tr><td colspan="12" style="text-align:center;color:var(--muted);">Tidak ada data.</td></tr><?php endif; ?>
  </table>
  </div>
</div>
<?= $this->endSection() ?>
