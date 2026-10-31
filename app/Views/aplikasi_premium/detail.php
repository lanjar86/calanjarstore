<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $tersedia = $p['stok'] > 0; ?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / <a href="<?= base_url('aplikasi-premium') ?>">Aplikasi Premium</a> / <?= esc($p['nama']) ?></div>

    <div class="detail-wrap">
      <div class="detail-img"><?php if (gambar_url($p['gambar'])): ?><img src="<?= esc(gambar_url($p['gambar'])) ?>" alt="<?= esc($p['nama']) ?>"><?php else: ?>👑<?php endif; ?></div>
      <div>
        <h1 style="margin:0 0 10px;color:var(--navy);"><?= esc($p['nama']) ?></h1>
        <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA (' . $p['stok'] . ')' : 'STOK HABIS' ?></span>
        <p style="margin:14px 0;color:#5a6280;"><?= nl2br(esc($p['deskripsi'])) ?></p>

        <table class="spec-table">
          <tr><td>Kode Produk</td><td><b><?= esc($p['kode']) ?></b></td></tr>
          <tr><td>Durasi</td><td><?= esc($p['durasi']) ?></td></tr>
          <tr><td>Metode Login</td><td><?= esc($p['metode_login']) ?></td></tr>
          <tr><td>Garansi</td><td><?= esc($p['garansi']) ?></td></tr>
        </table>

        <div class="harga" style="font-size:1.4rem;margin:14px 0;"><?= rupiah($p['harga']) ?></div>

        <?php if ($tersedia): ?>
          <a href="<?= base_url('pesan/premium/' . $p['id']) ?>" class="btn btn-order btn-block">🛒 Pesan Sekarang</a>
        <?php else: ?>
          <button class="btn btn-disabled btn-block" disabled>STOK HABIS</button>
          <a href="<?= base_url('aplikasi-premium') ?>" class="btn btn-outline btn-block" style="margin-top:10px;">Kembali ke Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
