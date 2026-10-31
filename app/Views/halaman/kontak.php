<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container" style="max-width:560px;">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / Kontak</div>
    <div class="layanan-box" style="text-align:center;">
      <div style="font-size:2.6rem;">💬</div>
      <h2 style="color:var(--navy);">Hubungi Admin</h2>
      <p style="color:#6a7191;">Ada pertanyaan seputar produk atau layanan? Chat langsung admin kami via WhatsApp.</p>
      <a href="<?= link_whatsapp('Halo bang, saya mau tanya-tanya tentang Calanjar Store') ?>" target="_blank" class="btn btn-wa btn-block">💬 Chat via WhatsApp</a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
