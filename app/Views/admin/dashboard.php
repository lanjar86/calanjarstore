<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar">
  <h1>📊 Dashboard</h1>
  <div style="color:var(--muted);font-size:.85rem;">Halo, <b><?= esc(session()->get('admin_username')) ?></b></div>
</div>

<div class="stat-grid">
  <div class="stat-box"><div class="num"><?= $totalPremium ?></div><div class="label">Produk Aplikasi Premium</div></div>
  <div class="stat-box"><div class="num"><?= $totalGame ?></div><div class="label">Akun Game</div></div>
  <div class="stat-box"><div class="num"><?= $pesananMasuk ?></div><div class="label">Pesanan Masuk (Belum Selesai)</div></div>
  <div class="stat-box"><div class="num"><?= $pesananSelesai ?></div><div class="label">Pesanan Selesai / Arsip</div></div>
</div>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);">Pesanan Terbaru</h3>
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>#</th><th>Jenis</th><th>Keterangan</th><th>Status</th><th>Tanggal</th></tr>
    <?php foreach ($pesananTerbaru as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= esc($p['jenis']) ?></td>
      <td><?= esc($p['keterangan']) ?></td>
      <td><span class="badge-status <?= esc(kelas_status($p['status'])) ?>"><?= esc($p['status']) ?></span></td>
      <td><?= esc($p['dibuat_pada']) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($pesananTerbaru)): ?><tr><td colspan="5" style="text-align:center;color:var(--muted);">Belum ada pesanan.</td></tr><?php endif; ?>
  </table>
  </div>
  <div style="margin-top:14px;"><a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline btn-sm">Lihat Semua Pesanan →</a></div>
</div>
<?= $this->endSection() ?>
