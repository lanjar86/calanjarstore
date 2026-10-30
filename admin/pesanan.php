<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';

$urutanStatus = ['Konfirmasi', 'Pembayaran', 'Proses', 'Pengiriman', 'Selesai'];

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    $status = $_POST['status'];
    if (in_array($status, $urutanStatus, true)) {
        $pdo->prepare("UPDATE pesanan SET status=? WHERE id=?")->execute([$status, (int)$_POST['id']]);
    }
    header('Location: ' . url('admin/pesanan.php?tab=' . ($_GET['tab'] ?? 'masuk')));
    exit;
}

// Hapus dari arsip
if (($_GET['aksi'] ?? '') === 'hapus' && isset($_GET['id'])) {
    $pdo->prepare("DELETE FROM pesanan WHERE id=?")->execute([(int)$_GET['id']]);
    header('Location: ' . url('admin/pesanan.php?tab=arsip'));
    exit;
}

$tab = $_GET['tab'] ?? 'masuk';
if ($tab === 'arsip') {
    $data = $pdo->query("SELECT * FROM pesanan WHERE status = 'Selesai' ORDER BY id DESC")->fetchAll();
} else {
    $data = $pdo->query("SELECT * FROM pesanan WHERE status != 'Selesai' ORDER BY id DESC")->fetchAll();
}

$judulHalaman = 'Pesanan';
$halamanAktif = 'pesanan';
require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="admin-topbar"><h1>📦 Pesanan</h1></div>

<div style="margin-bottom:16px;">
  <a href="<?= url('admin/pesanan.php?tab=masuk') ?>" class="btn <?= $tab === 'masuk' ? 'btn-order' : 'btn-outline' ?> btn-sm">Pesanan Masuk / Proses</a>
  <a href="<?= url('admin/pesanan.php?tab=arsip') ?>" class="btn <?= $tab === 'arsip' ? 'btn-order' : 'btn-outline' ?> btn-sm">Arsip (Selesai)</a>
</div>

<div class="admin-card">
  <div class="table-responsive">
  <table class="admin-table">
    <tr><th>#</th><th>Jenis</th><th>Keterangan</th><th>Pelanggan</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
    <?php foreach ($data as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= e($p['jenis']) ?></td>
      <td><?= e($p['keterangan']) ?></td>
      <td><?= e($p['nama_pelanggan'] ?: '-') ?></td>
      <td><span class="badge-status st-<?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
      <td><?= e($p['dibuat_pada']) ?></td>
      <td>
        <?php if ($tab === 'masuk'): ?>
        <form method="post" style="display:inline-flex;gap:6px;">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <select name="status" onchange="this.form.submit()">
            <?php foreach ($urutanStatus as $s): ?>
              <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <?php else: ?>
          <a href="<?= url('admin/pesanan.php?aksi=hapus&id=' . $p['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus arsip pesanan ini?')">Hapus</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($data)): ?><tr><td colspan="7" style="text-align:center;color:var(--muted);">Tidak ada data.</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
