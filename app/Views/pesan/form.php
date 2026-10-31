<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
  <div class="container" style="max-width:640px;">
    <div class="breadcrumb">
      <a href="<?= base_url() ?>">Beranda</a> /
      <a href="<?= base_url($produk['list']) ?>"><?= esc($produk['label']) ?></a> /
      <a href="<?= base_url($produk['detail']) ?>"><?= esc($produk['nama']) ?></a> / Pesan
    </div>
    <div class="section-title"><h2>🧾 Pesan &amp; Bayar</h2><p>Isi data, bayar lewat QRIS, lalu unggah bukti pembayaran</p></div>

    <?php if ($errors): ?>
      <div class="alert alert-error" role="alert"><?= implode('<br>', array_map('esc', $errors)) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('pesan/' . $tipe . '/' . $id) ?>" enctype="multipart/form-data" id="formPesan" novalidate>
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= (int) $maxBukti ?>">
      <?= csrf_field() ?>
      <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
        <label>Jangan diisi<input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label>
      </div>

      <!-- 1. DATA PESANAN -->
      <div class="layanan-box co-step">
        <h3><span class="co-num">1</span> Data Pesanan</h3>
        <div class="form-group">
          <label for="nama">Nama Pemesan</label>
          <input type="text" id="nama" name="nama" value="<?= esc($nama) ?>" maxlength="100" placeholder="Nama lengkap kamu" autocomplete="name" required>
        </div>
        <div class="form-group">
          <label for="wa">Nomor WhatsApp</label>
          <input type="tel" id="wa" name="wa" value="<?= esc($waInput) ?>" maxlength="20" placeholder="Contoh: 081234567890" inputmode="tel" autocomplete="tel" required>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="jumlah">Jumlah (stok: <?= (int)$produk['stok'] ?>)</label>
          <div class="qty-box">
            <button type="button" id="qtyMin" aria-label="Kurangi jumlah">−</button>
            <input type="number" id="jumlah" name="jumlah" value="<?= (int)$jumlah ?>" min="1" max="<?= (int)$produk['stok'] ?>" inputmode="numeric" required>
            <button type="button" id="qtyPlus" aria-label="Tambah jumlah">+</button>
          </div>
        </div>
      </div>

      <!-- 2. RINGKASAN + QRIS -->
      <div class="layanan-box co-step">
        <h3><span class="co-num">2</span> Ringkasan &amp; Pembayaran QRIS</h3>
        <table class="spec-table">
          <tr><td>Produk</td><td><b><?= esc($produk['nama']) ?></b> <span style="color:var(--muted);">(<?= esc($produk['kode']) ?>)</span></td></tr>
          <tr><td>Harga Satuan</td><td><?= rupiah($produk['harga']) ?></td></tr>
          <tr><td>Jumlah</td><td id="sumJumlah"><?= (int)$jumlah ?></td></tr>
          <tr><td>Nama Pemesan</td><td id="sumNama"><?= $nama !== '' ? esc($nama) : '-' ?></td></tr>
          <tr><td>No. WhatsApp</td><td id="sumWa"><?= $waInput !== '' ? esc($waInput) : '-' ?></td></tr>
          <tr class="total-row"><td>Total Bayar</td><td id="sumTotal"><?= rupiah($totalAwal) ?></td></tr>
        </table>

        <div class="qris-box">
          <p class="qris-title">Scan QRIS di bawah ini</p>
          <a href="<?= base_url($qris) ?>" target="_blank" rel="noopener" title="Buka QRIS ukuran penuh">
            <img src="<?= base_url($qris) ?>" alt="QRIS Calanjar Store" class="qris-img">
          </a>
          <p class="qris-nominal">Bayar sesuai total: <b id="qrisTotal"><?= rupiah($totalAwal) ?></b></p>
          <a href="<?= base_url($qris) ?>" download="QRIS-CalanjarStore.png" class="btn btn-outline btn-sm">⬇ Simpan Gambar QRIS</a>
          <p class="qris-hint">Di HP: simpan gambar QRIS lalu buka dari menu <i>Scan / Upload QR</i> di aplikasi e-wallet atau m-banking kamu. Pastikan nominal sesuai total, lalu screenshot bukti pembayarannya.</p>
        </div>
      </div>

      <!-- 3. UPLOAD BUKTI -->
      <div class="layanan-box co-step">
        <h3><span class="co-num">3</span> Upload Bukti Pembayaran</h3>
        <input type="file" id="bukti" name="bukti" accept=".jpg,.jpeg,.png,image/jpeg,image/png" hidden>
        <button type="button" class="btn btn-outline btn-block" id="btnPilih">📎 Upload Bukti Pembayaran</button>
        <p class="upload-hint">Format JPG, JPEG, PNG • maksimal 5 MB</p>
        <div id="buktiError" class="alert alert-error" style="display:none;margin:10px 0 0;" role="alert"></div>
        <div id="buktiPreview" class="bukti-preview" style="display:none;">
          <img id="buktiImg" alt="Preview bukti pembayaran">
          <div id="buktiNama" class="bukti-nama"></div>
          <button type="button" class="btn btn-danger btn-sm" id="btnHapus">Hapus / Ganti</button>
        </div>

        <button type="submit" class="btn btn-order btn-block" id="btnKirim" style="margin-top:18px;">✅ Kirim Pesanan</button>
        <p class="upload-hint" style="margin-top:10px;">Setelah dikirim, pesanan akan diverifikasi admin terlebih dahulu.</p>
      </div>
    </form>
  </div>
</section>

<script>
(function () {
  var harga = <?= (int)$produk['harga'] ?>, stok = <?= (int)$produk['stok'] ?>, MAKS = <?= (int) $maxBukti ?>;
  var $ = function (id) { return document.getElementById(id); };
  var form = $('formPesan'), inJumlah = $('jumlah'), inNama = $('nama'), inWa = $('wa'), inFile = $('bukti');

  function rp(n) { return 'Rp ' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
  function qty() {
    var q = parseInt(inJumlah.value, 10);
    if (isNaN(q) || q < 1) q = 1;
    if (q > stok) q = stok;
    return q;
  }
  function hitung() {
    var q = qty();
    $('sumJumlah').textContent = q;
    $('sumTotal').textContent = rp(harga * q);
    $('qrisTotal').textContent = rp(harga * q);
  }
  inJumlah.addEventListener('input', hitung);
  inJumlah.addEventListener('change', function () { inJumlah.value = qty(); hitung(); });
  $('qtyMin').addEventListener('click', function () { inJumlah.value = Math.max(1, qty() - 1); hitung(); });
  $('qtyPlus').addEventListener('click', function () { inJumlah.value = Math.min(stok, qty() + 1); hitung(); });
  inNama.addEventListener('input', function () { $('sumNama').textContent = inNama.value.trim() || '-'; });
  inWa.addEventListener('input', function () { $('sumWa').textContent = inWa.value.trim() || '-'; });

  // ----- Upload & preview bukti -----
  var urlPreview = null;
  function tampilError(pesan) {
    var box = $('buktiError');
    box.textContent = pesan || '';
    box.style.display = pesan ? 'block' : 'none';
  }
  function resetBukti() {
    inFile.value = '';
    if (urlPreview) { URL.revokeObjectURL(urlPreview); urlPreview = null; }
    $('buktiPreview').style.display = 'none';
    $('buktiImg').removeAttribute('src');
  }
  $('btnPilih').addEventListener('click', function () { inFile.click(); });
  $('btnHapus').addEventListener('click', function () { resetBukti(); tampilError(''); });

  inFile.addEventListener('change', function () {
    tampilError('');
    var file = inFile.files && inFile.files[0];
    if (!file) { resetBukti(); return; }
    var ok = /\.(jpe?g|png)$/i.test(file.name) && /^image\/(jpeg|png)$/.test(file.type);
    if (!ok) { resetBukti(); tampilError('Format bukti pembayaran harus JPG, JPEG, atau PNG.'); return; }
    if (file.size > MAKS) { resetBukti(); tampilError('Ukuran file terlalu besar (maksimal 5 MB).'); return; }
    if (urlPreview) URL.revokeObjectURL(urlPreview);
    urlPreview = URL.createObjectURL(file);
    $('buktiImg').src = urlPreview;
    $('buktiNama').textContent = file.name;
    $('buktiPreview').style.display = 'block';
  });

  // ----- Validasi sebelum kirim -----
  form.addEventListener('submit', function (ev) {
    var pesan = '';
    if (inNama.value.trim().length < 2) pesan = 'Nama pemesan wajib diisi.';
    else if (!/^(?:0|62|\+62)?8\d{7,12}$/.test(inWa.value.replace(/[\s\-]/g, ''))) pesan = 'Nomor WhatsApp tidak valid. Contoh: 081234567890.';
    else if (!inFile.files || !inFile.files[0]) pesan = 'Bukti pembayaran wajib diunggah.';
    if (pesan) {
      ev.preventDefault();
      tampilError(pesan);
      $('buktiError').scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    inJumlah.value = qty();
    var btn = $('btnKirim');
    btn.disabled = true;
    btn.textContent = 'Mengirim pesanan...';
  });
})();
</script>
<?= $this->endSection() ?>
