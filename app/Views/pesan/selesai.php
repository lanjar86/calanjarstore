<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container" style="max-width:560px;">
    <div class="layanan-box" style="text-align:center;">
      <div style="font-size:2.6rem;margin-bottom:10px;">✅</div>
      <h2 style="color:var(--navy);margin:0 0 8px;">Pesanan Berhasil Dikirim</h2>
      <p style="color:var(--muted);margin:0 0 4px;">Pesanan kamu sedang <b>menunggu verifikasi</b> pembayaran oleh admin.</p>
      <p style="color:var(--muted);margin:0 0 16px;font-size:.88rem;">Simpan kode pesanan di bawah ini untuk konfirmasi ke admin.</p>

      <div class="kode-pesanan"><?= esc($ps['kode_pesanan']) ?></div>

      <table class="spec-table" style="text-align:left;">
        <tr><td>Produk</td><td><b><?= esc($ps['keterangan']) ?></b></td></tr>
        <tr><td>Jumlah</td><td><?= (int)$ps['jumlah'] ?></td></tr>
        <tr><td>Total Bayar</td><td><b style="color:var(--primary);"><?= rupiah($ps['total']) ?></b></td></tr>
        <tr><td>Nama Pemesan</td><td><?= esc($ps['nama_pelanggan']) ?></td></tr>
        <tr><td>No. WhatsApp</td><td><?= esc($ps['no_wa']) ?></td></tr>
        <tr><td>Status</td><td><span class="badge-status <?= esc(kelas_status($statusTampil)) ?>"><?= esc($statusTampil) ?></span></td></tr>
      </table>

      <a href="<?= esc(link_whatsapp($pesanWA)) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-block" style="margin-top:16px;">💬 Hubungi Admin via WhatsApp</a>
      <a href="<?= base_url() ?>" class="btn btn-outline btn-block" style="margin-top:10px;">Kembali ke Beranda</a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
