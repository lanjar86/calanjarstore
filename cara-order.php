<?php
require_once __DIR__ . '/config.php';
$judulHalaman = 'Cara Order';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container" style="max-width:760px;">
    <div class="breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> / Cara Order</div>
    <div class="section-title"><h2>📋 Cara Order</h2><p>Panduan langkah order di Calanjar Store</p></div>

    <div class="layanan-box">
      <div class="info-item"><b>1. Pilih Menu</b>Buka website lalu pilih salah satu dari 4 menu: Aplikasi Premium, Akun Game, Convert Saldo, atau Jasa Balikin Akun.</div>
      <div class="info-item"><b>2. Pilih Produk / Layanan</b>Lihat daftar produk, cek detail (harga, spesifikasi, garansi), lalu pastikan status stok tersedia.</div>
      <div class="info-item"><b>3. Klik Tombol ORDER</b>Kamu akan diarahkan otomatis ke WhatsApp admin dengan template chat sesuai produk yang dipilih.</div>
      <div class="info-item"><b>4. Konfirmasi &amp; Pembayaran</b>Tunggu balasan admin, lakukan konfirmasi pesanan, lalu bayar sesuai instruksi yang diberikan.</div>
      <div class="info-item"><b>5. Pesanan Diproses</b>Setelah pembayaran dikonfirmasi, pesanan diproses oleh penjual.</div>
      <div class="info-item"><b>6. Produk Dikirim</b>Produk/akun/layanan dikirimkan ke kamu melalui WhatsApp. Selesai!</div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
