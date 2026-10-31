<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-topbar"><h1>🔔 Tes Telegram</h1></div>

<div class="admin-card" style="margin-bottom:16px;">
  <h3 style="margin-top:0;color:var(--navy);">Status Konfigurasi (.env)</h3>
  <table class="spec-table">
    <tr><td>TELEGRAM_BOT_TOKEN</td><td><?= $cfg ? '✅ Terisi &amp; formatnya valid' : '❌ Belum diisi / format salah' ?></td></tr>
    <tr><td>TELEGRAM_CHAT_ID</td><td><?= $cfg ? '✅ Terisi &amp; formatnya valid' : '❌ Belum diisi / format salah' ?></td></tr>
    <tr><td>Ekstensi cURL PHP</td><td><?= function_exists('curl_init') ? '✅ Aktif' : '❌ Belum aktif' ?></td></tr>
  </table>
  <p style="color:var(--muted);font-size:.85rem;margin-bottom:0;">Token tidak pernah ditampilkan di halaman ini. Panduan pengisian ada di <code>docs/README_TELEGRAM.md</code>.</p>
</div>

<?php if ($pesanLain): ?><div class="alert alert-error"><?= esc($pesanLain) ?></div><?php endif; ?>

<?php if ($hasil !== null): ?>
  <div class="alert <?= $hasil['ok'] ? 'alert-success' : 'alert-error' ?>" role="status">
    <b><?= esc($judulTes) ?>: <?= $hasil['ok'] ? 'BERHASIL ✅' : 'GAGAL ❌' ?></b><br>
    <?php if ($hasil['ok'] && is_array($hasil['hasil']) && isset($hasil['hasil']['username'])): ?>
      Bot terhubung: @<?= esc($hasil['hasil']['username']) ?>
    <?php elseif (!$hasil['ok']): ?>
      <?= esc($hasil['deskripsi']) ?>
    <?php else: ?>
      Cek Telegram Anda, pesan/foto seharusnya sudah masuk.
    <?php endif; ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0;color:var(--navy);">Jalankan Tes</h3>
  <form method="post" style="display:flex;flex-wrap:wrap;gap:10px;">
    <?= csrf_field() ?>
    <button class="btn btn-outline" name="aksi" value="koneksi">1. Tes Koneksi Bot</button>
    <button class="btn btn-outline" name="aksi" value="pesan">2. Tes Kirim Pesan</button>
    <button class="btn btn-outline" name="aksi" value="foto">3. Tes Kirim Foto</button>
    <button class="btn btn-order" name="aksi" value="pesanan">4. Simulasi Pesanan Baru</button>
  </form>
  <p style="color:var(--muted);font-size:.85rem;margin-bottom:0;">Tes 4 mengirim notifikasi contoh lengkap (pesan + foto) tanpa menyimpan pesanan apa pun ke database.</p>
</div>
<?= $this->endSection() ?>
