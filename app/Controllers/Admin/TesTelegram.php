<?php

namespace App\Controllers\Admin;

use App\Libraries\BatasLaju;
use App\Libraries\Telegram;
use Config\Toko;

/**
 * Tes integrasi Telegram (dulu: admin/tes_telegram.php).
 * Hanya admin yang login; setiap tes memakai token CSRF + dibatasi 10x per menit.
 * Token tidak pernah ditampilkan (hanya status "terisi / belum").
 */
class TesTelegram extends AdminController
{
    public function index()
    {
        $tg        = new Telegram();
        $hasil     = null;
        $judulTes  = '';
        $pesanLain = session()->getFlashdata('galat') ?? '';

        if (strtolower($this->request->getMethod()) === 'post') {
            $aksi = (string) $this->request->getPost('aksi');
            $logo = FCPATH . 'assets/img/logo.png';

            if (! BatasLaju::izinkan('tes-telegram', 10, 60)) {
                $pesanLain = 'Terlalu sering mengetes. Tunggu satu menit.';
            } elseif ($aksi === 'koneksi') {
                $judulTes = 'Tes koneksi bot (getMe)';
                $hasil    = $tg->tesKoneksi();
            } elseif ($aksi === 'pesan') {
                $judulTes = 'Tes kirim pesan';
                $hasil    = $tg->kirimPesan('✅ Tes dari ' . nama_toko() . "\nJika pesan ini muncul, pengiriman pesan Telegram berhasil.\nWaktu: " . date('d-m-Y H:i:s') . ' WIB');
            } elseif ($aksi === 'foto') {
                $judulTes = 'Tes kirim foto (sendPhoto)';
                $hasil    = $tg->kirimFoto($logo, '📎 Tes foto dari ' . nama_toko() . "\nGambar ini adalah logo toko (contoh bukti pembayaran).");
            } elseif ($aksi === 'pesanan') {
                $judulTes = 'Simulasi notifikasi pesanan baru';
                $r = $tg->notifikasiPesanan([
                    'kode_pesanan'   => 'TES' . date('ymdHis'),
                    'nama_pelanggan' => 'Pelanggan Contoh',
                    'no_wa'          => '6281234567890',
                    'keterangan'     => 'Produk Contoh (TES)',
                    'jumlah'         => 2,
                    'total'          => 50000,
                    'status'         => Toko::STATUS_MENUNGGU_VERIF,
                    'tanggal'        => date('d-m-Y H:i'),
                ], $logo);
                $okPesan = ! empty($r['pesan']['ok']);
                $okFoto  = ! empty($r['foto']['ok']);
                $hasil   = [
                    'ok'        => $okPesan && $okFoto,
                    'deskripsi' => 'Pesan: ' . ($okPesan ? 'terkirim' : 'GAGAL - ' . ($r['pesan']['deskripsi'] ?? '-'))
                                 . ' | Foto: ' . ($okFoto ? 'terkirim' : 'GAGAL - ' . ($r['foto']['deskripsi'] ?? 'tidak dikirim')),
                    'hasil'     => null,
                ];
            }
        }

        return view('admin/tes_telegram', [
            'judul'        => 'Tes Telegram',
            'halamanAktif' => 'telegram',
            'cfg'          => $tg->konfigurasi(),
            'hasil'        => $hasil,
            'judulTes'     => $judulTes,
            'pesanLain'    => $pesanLain,
        ]);
    }
}
