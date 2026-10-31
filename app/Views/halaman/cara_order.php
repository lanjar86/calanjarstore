<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container" style="max-width:760px;">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / Cara Order</div>
    <div class="section-title"><h2>📋 Cara Order</h2><p>Panduan langkah order di Calanjar Store</p></div>

    <div class="layanan-box">
      <div class="info-item"><b>1. Pilih Menu</b>Buka website lalu pilih salah satu dari 4 menu: Aplikasi Premium, Akun Game, Convert Saldo, atau Jasa Balikin Akun.</div>
      <div class="info-item"><b>2. Pilih Produk / Layanan</b>Lihat daftar produk, cek detail (harga, spesifikasi, garansi), lalu pastikan status stok tersedia.</div>
      <div class="info-item"><b>3. Klik Tombol ORDER / Pesan Sekarang</b>Untuk Aplikasi Premium &amp; Akun Game, isi nama, nomor WhatsApp, dan jumlah. Untuk Convert Saldo &amp; Jasa Balikin Akun, kamu diarahkan ke WhatsApp admin dengan template chat otomatis.</div>
      <div class="info-item"><b>4. Bayar via QRIS &amp; Upload Bukti</b>Scan QRIS sesuai total pembayaran, lalu upload screenshot bukti pembayaran (JPG/PNG) dan klik Kirim Pesanan. Pesanan akan diverifikasi admin.</div>
      <div class="info-item"><b>5. Pesanan Diproses</b>Setelah pembayaran dikonfirmasi, pesanan diproses oleh penjual.</div>
      <div class="info-item"><b>6. Produk Dikirim</b>Produk/akun/layanan dikirimkan ke kamu melalui WhatsApp. Selesai!</div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
