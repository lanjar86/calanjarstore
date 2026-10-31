<?php

namespace App\Controllers;

use App\Libraries\BatasLaju;
use App\Libraries\Telegram;
use App\Models\AkunGameModel;
use App\Models\AplikasiPremiumModel;
use App\Models\PesananModel;
use CodeIgniter\Security\Exceptions\SecurityException;
use Config\Toko;
use Throwable;

/**
 * Pemesanan & pembayaran QRIS (Aplikasi Premium & Akun Game).
 * Alur: isi data -> bayar lewat QRIS -> upload bukti -> kirim pesanan -> menunggu verifikasi admin.
 * Tanpa payment gateway: QRIS memakai gambar milik toko (public/assets/img/qris.png).
 */
class Pesan extends TokoController
{
    /** Ambil data produk sesuai tipe; null jika tidak ada. */
    private function ambilProduk(string $tipe, int $id): ?array
    {
        if ($tipe === 'premium') {
            $r = (new AplikasiPremiumModel())->find($id);
            if ($r) {
                return [
                    'nama'   => $r['nama'], 'kode' => $r['kode'], 'harga' => (int) $r['harga'], 'stok' => (int) $r['stok'],
                    'label'  => 'Aplikasi Premium', 'list' => 'aplikasi-premium',
                    'detail' => 'aplikasi-premium/' . $r['id'],
                ];
            }
        } elseif ($tipe === 'game') {
            $r = (new AkunGameModel())->find($id);
            if ($r) {
                return [
                    'nama'   => $r['nama_game'], 'kode' => $r['kode'], 'harga' => (int) $r['harga'], 'stok' => (int) $r['stok'],
                    'label'  => 'Akun Game', 'list' => 'akun-game',
                    'detail' => 'akun-game/' . $r['id'],
                ];
            }
        }

        return null;
    }

    private function redirectKosong(string $tipe)
    {
        $tujuan = $tipe === 'premium' ? 'aplikasi-premium' : ($tipe === 'game' ? 'akun-game' : '');

        return redirect()->to(base_url($tujuan));
    }

    private function tampilForm(string $tipe, int $id, array $produk, array $errors = [], string $nama = '', string $waInput = '', int $jumlah = 1)
    {
        return view('pesan/form', [
            'judul'     => 'Pesan ' . $produk['nama'],
            'tipe'      => $tipe,
            'id'        => $id,
            'produk'    => $produk,
            'errors'    => $errors,
            'nama'      => $nama,
            'waInput'   => $waInput,
            'jumlah'    => $jumlah,
            'totalAwal' => $produk['harga'] * $jumlah,
            'maxBukti'  => config('Toko')->buktiMaxBytes,
            'qris'      => config('Toko')->qrisImage,
        ]);
    }

    // ------------------------------------------------------
    // GET pesan/{tipe}/{id}  -> tampilkan form
    // ------------------------------------------------------
    public function form($tipe = '', $id = 0)
    {
        $id     = (int) $id;
        $produk = $this->ambilProduk((string) $tipe, $id);
        if (! $produk || $produk['stok'] <= 0) {
            return $this->redirectKosong((string) $tipe);
        }

        return $this->tampilForm($tipe, $id, $produk);
    }

    // ------------------------------------------------------
    // POST pesan/{tipe}/{id}  -> proses form (Kirim Pesanan)
    // ------------------------------------------------------
    public function kirim($tipe = '', $id = 0)
    {
        $tipe   = (string) $tipe;
        $id     = (int) $id;
        $produk = $this->ambilProduk($tipe, $id);
        if (! $produk || $produk['stok'] <= 0) {
            return $this->redirectKosong($tipe);
        }

        $errors  = [];
        $nama    = trim((string) $this->request->getPost('nama'));
        $waInput = trim((string) $this->request->getPost('wa'));
        $jumlah  = (int) ($this->request->getPost('jumlah') ?? 1);

        // Jika total upload melebihi post_max_size, PHP mengosongkan $_POST sepenuhnya
        if (empty($this->request->getPost()) && (int) $this->request->getServer('CONTENT_LENGTH') > 0) {
            $errors[] = 'Ukuran data yang dikirim terlalu besar. Bukti pembayaran maksimal 5 MB.';
        } else {
            // Token CSRF: mencegah situs lain mengirim form pesanan (dan memicu notifikasi Telegram)
            try {
                service('security')->verify($this->request);
            } catch (SecurityException $e) {
                $errors[] = 'Sesi formulir sudah kedaluwarsa. Silakan muat ulang halaman lalu kirim kembali.';
            }
        }

        // Kolom jebakan (honeypot) terisi = bot. Diam-diam abaikan.
        if (empty($errors) && ! empty($this->request->getPost('website'))) {
            return redirect()->to(base_url());
        }

        $wa         = null;
        $ekstBukti  = null;
        $fileBukti  = null;

        if (empty($errors)) {
            if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
                $errors[] = 'Nama pemesan wajib diisi (2–100 karakter).';
            }
            $wa = normalisasi_wa($waInput);
            if ($wa === null) {
                $errors[] = 'Nomor WhatsApp tidak valid. Contoh: 081234567890.';
            }
            if ($jumlah < 1 || $jumlah > $produk['stok']) {
                $errors[] = 'Jumlah tidak valid. Stok tersedia: ' . $produk['stok'] . '.';
                $jumlah   = max(1, min($jumlah, $produk['stok']));
            }

            // ---- Validasi bukti pembayaran (wajib) ----
            $maks = config('Toko')->buktiMaxBytes;
            $f    = $this->request->getFile('bukti');
            if (! $f || $f->getError() === UPLOAD_ERR_NO_FILE) {
                $errors[] = 'Bukti pembayaran wajib diunggah.';
            } elseif ($f->getError() === UPLOAD_ERR_INI_SIZE || $f->getError() === UPLOAD_ERR_FORM_SIZE || $f->getSize() > $maks) {
                $errors[] = 'Ukuran bukti pembayaran terlalu besar (maksimal 5 MB).';
            } elseif ($f->getError() !== UPLOAD_ERR_OK || ! $f->isValid()) {
                $errors[] = 'Upload bukti pembayaran gagal, silakan coba lagi.';
            } else {
                $ekstAsli = strtolower((string) $f->getClientExtension());
                $mime     = (string) $f->getMimeType();
                $petaMime = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

                if (! in_array($ekstAsli, ['jpg', 'jpeg', 'png'], true) || ! isset($petaMime[$mime]) || @getimagesize($f->getTempName()) === false) {
                    $errors[] = 'Format bukti pembayaran harus JPG, JPEG, atau PNG.';
                } else {
                    $ekstBukti = $petaMime[$mime];
                    $fileBukti = $f;
                }
            }
        }

        // ---- Batasi laju (anti-spam): per IP & per nomor WhatsApp ----
        if (empty($errors)) {
            $ipPengunjung = (string) $this->request->getIPAddress();
            if (! BatasLaju::izinkan('pesan-ip:' . $ipPengunjung, 5, 600) || ! BatasLaju::izinkan('pesan-wa:' . $wa, 3, 600)) {
                $errors[] = 'Terlalu banyak pesanan dalam waktu singkat. Silakan coba lagi beberapa menit lagi.';
            }
        }

        if (empty($errors)) {
            $namaFile = 'bukti_' . bin2hex(random_bytes(12)) . '.' . $ekstBukti;
            $dirBukti = WRITEPATH . 'uploads_bukti/';

            try {
                $fileBukti->move($dirBukti, $namaFile);
            } catch (Throwable $e) {
                log_message('error', 'Simpan bukti gagal: ' . $e->getMessage());
                $errors[] = 'Gagal menyimpan bukti pembayaran. Pastikan folder writable/uploads_bukti bisa ditulis.';
                $namaFile = null;
            }

            if ($namaFile !== null) {
                $kode  = 'CS' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
                $total = $produk['harga'] * $jumlah; // dihitung ulang di server, tidak percaya angka dari browser

                try {
                    $idBaru = (new PesananModel())->insert([
                        'jenis'          => $tipe,
                        'keterangan'     => $produk['nama'],
                        'nama_pelanggan' => $nama,
                        'status'         => Toko::STATUS_MENUNGGU_VERIF,
                        'kode_pesanan'   => $kode,
                        'no_wa'          => $wa,
                        'jumlah'         => $jumlah,
                        'total'          => $total,
                        'bukti_bayar'    => $namaFile,
                    ]);
                } catch (Throwable $ex) {
                    log_message('error', 'Simpan pesanan gagal: ' . $ex->getMessage());
                    $idBaru = false;
                }

                if ($idBaru === false || $idBaru === 0 || $idBaru === '0') {
                    @unlink($dirBukti . $namaFile);
                    $errors[] = 'Pesanan gagal disimpan, silakan coba lagi.';
                } else {
                    session()->set('pesanan_sukses', (int) $idBaru);

                    // ---- Notifikasi Telegram (gagal kirim TIDAK membatalkan pesanan) ----
                    // Batas cadangan: maks 60 notifikasi/jam untuk seluruh toko, agar bot tidak bisa dibanjiri.
                    $tg = new Telegram();
                    if ($tg->siap() && BatasLaju::izinkan('telegram-global', 60, 3600)) {
                        $tg->notifikasiPesanan([
                            'kode_pesanan'   => $kode,
                            'nama_pelanggan' => $nama,
                            'no_wa'          => $wa,
                            'keterangan'     => $produk['nama'],
                            'jumlah'         => $jumlah,
                            'total'          => $total,
                            'status'         => Toko::STATUS_MENUNGGU_VERIF,
                            'tanggal'        => date('d-m-Y H:i'),
                        ], $dirBukti . $namaFile);
                    } elseif (! $tg->siap()) {
                        $tg->log('Notifikasi dilewati: TELEGRAM_BOT_TOKEN / TELEGRAM_CHAT_ID belum diisi di .env');
                    }

                    return redirect()->to(base_url('pesan/selesai'));
                }
            }
        }

        return $this->tampilForm($tipe, $id, $produk, $errors, $nama, $waInput, $jumlah);
    }

    // ------------------------------------------------------
    // GET pesan/selesai  -> halaman sukses
    // ------------------------------------------------------
    public function selesai()
    {
        $idSukses = (int) session()->get('pesanan_sukses');
        $ps       = $idSukses > 0 ? (new PesananModel())->find($idSukses) : null;
        if (! $ps) {
            return redirect()->to(base_url());
        }

        $statusTampil = ($ps['status'] === 'Pembayaran') ? Toko::STATUS_MENUNGGU_VERIF : $ps['status'];

        return view('pesan/selesai', [
            'judul'        => 'Pesanan Diterima',
            'ps'           => $ps,
            'statusTampil' => $statusTampil,
            'pesanWA'      => "Halo admin, saya sudah order dan upload bukti pembayaran. Kode pesanan: {$ps['kode_pesanan']}",
        ]);
    }
}
