<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $tersedia = $g['stok'] > 0; ?>
<section class="section">
  <div class="container">
    <div class="breadcrumb"><a href="<?= base_url() ?>">Beranda</a> / <a href="<?= base_url('akun-game') ?>">Akun Game</a> / <?= esc($g['nama_game']) ?></div>

    <div class="detail-wrap">
      <div class="detail-img"><?php if (gambar_url($g['gambar'])): ?><img src="<?= esc(gambar_url($g['gambar'])) ?>" alt="<?= esc($g['nama_game']) ?>"><?php else: ?>🎮<?php endif; ?></div>
      <div>
        <h1 style="margin:0 0 10px;color:var(--navy);"><?= esc($g['nama_game']) ?></h1>
        <span class="stok-badge <?= $tersedia ? 'stok-ada' : 'stok-habis' ?>"><?= $tersedia ? 'STOK TERSEDIA (' . $g['stok'] . ')' : 'STOK HABIS' ?></span>
        <p style="margin:14px 0;color:#5a6280;"><?= nl2br(esc($g['deskripsi'])) ?></p>

        <table class="spec-table">
          <tr><td>Kode Akun</td><td><b><?= esc($g['kode']) ?></b></td></tr>
          <tr><td>Rank</td><td><?= esc($g['rank_akun']) ?></td></tr>
          <tr><td>Skin / Hero</td><td><?= esc($g['skin_hero']) ?></td></tr>
          <tr><td>Server</td><td><?= esc($g['server']) ?></td></tr>
          <tr><td>Garansi</td><td><?= esc($g['garansi']) ?></td></tr>
        </table>

        <div class="harga" style="font-size:1.4rem;margin:14px 0;"><?= rupiah($g['harga']) ?></div>

        <?php if ($tersedia): ?>
          <a href="<?= base_url('pesan/game/' . $g['id']) ?>" class="btn btn-order btn-block">🛒 Pesan Sekarang</a>
        <?php else: ?>
          <button class="btn btn-disabled btn-block" disabled>STOK HABIS</button>
          <a href="<?= base_url('akun-game') ?>" class="btn btn-outline btn-block" style="margin-top:10px;">Kembali ke Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
