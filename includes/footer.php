<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col footer-about">
        <div class="brand" style="display:flex;align-items:center;gap:10px;">
          <img src="<?= url('assets/img/logo.png') ?>" alt="<?= NAMA_TOKO ?>" style="width:30px;height:30px;object-fit:contain;">
          <span class="brand-text">Calanjar Store</span>
        </div>
        <p class="footer-desc">Toko online terpercaya untuk aplikasi premium, akun game, convert saldo e-wallet, dan jasa balikin akun. Proses cepat, aman, dan bergaransi — order tinggal klik, langsung terhubung ke WhatsApp admin.</p>
      </div>

      <div class="footer-col">
        <h4>Menu</h4>
        <a href="<?= url('index.php') ?>">Beranda</a>
        <a href="<?= url('aplikasi-premium.php') ?>">Aplikasi Premium</a>
        <a href="<?= url('akun-game.php') ?>">Akun Game</a>
        <a href="<?= url('convert-saldo.php') ?>">Convert Saldo</a>
        <a href="<?= url('jasa-balikin-akun.php') ?>">Jasa Balikin Akun</a>
      </div>

      <div class="footer-col">
        <h4>Bantuan</h4>
        <a href="<?= url('cara-order.php') ?>">Cara Order</a>
        <a href="<?= url('testimoni.php') ?>">Testimoni</a>
        <a href="<?= url('faq.php') ?>">FAQ</a>
        <a href="<?= url('garansi.php') ?>">Garansi</a>
      </div>

      <div class="footer-col">
        <h4>Hubungi Kami</h4>
        <p class="footer-desc">Ada pertanyaan seputar produk atau pesanan? Chat admin kami, respon cepat setiap hari.</p>
        <a href="<?= link_whatsapp('Halo bang, saya mau tanya-tanya tentang Calanjar Store') ?>" target="_blank" class="btn btn-wa btn-sm" style="display:inline-block;margin-top:6px;">💬 Chat WhatsApp</a>
      </div>
    </div>

    <div class="copy">&copy; <?= date('Y') ?> Calanjar Store. Semua hak dilindungi.</div>
  </div>
</footer>

<a href="<?= link_whatsapp('Halo bang, saya mau tanya-tanya tentang Calanjar Store') ?>" target="_blank" class="wa-float" title="Chat WhatsApp">💬</a>

</body>
</html>
