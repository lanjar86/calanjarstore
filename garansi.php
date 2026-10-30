<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Garansi';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container" style="max-width:760px;">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Garansi</div>
    <div class="section-title"><h2>✅ Informasi Garansi</h2><p>Garansi produk atau layanan Calanjar Store</p></div>

    <div class="layanan-box">
      <div class="info-item"><b>👑 Aplikasi Premium</b>Garansi sesuai keterangan pada masing-masing produk (umumnya full selama masa aktif langganan).</div>
      <div class="info-item"><b>🎮 Akun Game</b>Garansi 3x24 jam untuk kendala login/data akun sejak akun diterima, selama tidak diubah pihak pembeli.</div>
      <div class="info-item"><b>🔄 Convert Saldo</b>Dana dijamin masuk sesuai jumlah yang dikonfirmasi. Jika gagal, dana akan dikembalikan penuh.</div>
      <div class="info-item"><b>✅ Jasa Balikin Akun</b>Garansi uang kembali apabila proses pemulihan akun tidak berhasil dilakukan.</div>
      <div class="info-item"><b>Catatan</b>Klaim garansi dilakukan melalui WhatsApp admin dengan menyertakan bukti transaksi.</div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
