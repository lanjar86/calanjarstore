<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container" style="max-width:560px;">
    <div class="layanan-box" style="text-align:center;">
      <div style="font-size:2.6rem;margin-bottom:10px;">💬</div>
      <h2 style="color:var(--navy);margin:0 0 8px;">Diarahkan ke WhatsApp</h2>
      <p style="color:#6a7191;">Kamu akan diarahkan ke WhatsApp admin dengan template chat otomatis untuk:</p>
      <p style="font-weight:700;color:var(--navy);"><?= esc($namaItem) ?></p>

      <div style="background:var(--abu);border-radius:10px;padding:14px;text-align:left;font-size:.88rem;color:#3c4260;margin:16px 0;">
        "<?= esc($pesan) ?>"
      </div>

      <a href="<?= esc($linkWA) ?>" target="_blank" class="btn btn-wa btn-block">💬 Lanjutkan ke WhatsApp</a>
      <p style="font-size:.8rem;color:#9096ab;margin-top:14px;">Tidak otomatis terbuka? Klik tombol di atas. Setelah chat terkirim, tunggu balasan admin untuk konfirmasi &amp; instruksi pembayaran.</p>
    </div>
  </div>
</section>

<script>
  // Auto redirect ke WhatsApp setelah 1.2 detik
  setTimeout(function () {
    window.location.href = <?= json_encode($linkWA, JSON_UNESCAPED_SLASHES) ?>;
  }, 1200);
</script>
<?= $this->endSection() ?>
