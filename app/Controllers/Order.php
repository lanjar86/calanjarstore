<?php

namespace App\Controllers;

use App\Models\ConvertSaldoModel;
use App\Models\JasaBalikinModel;
use App\Models\PesananModel;

/**
 * Order lewat WhatsApp (Convert Saldo & Jasa Balikin Akun).
 * Aplikasi Premium & Akun Game memakai pemesanan + pembayaran QRIS (controller Pesan).
 */
class Order extends TokoController
{
    public function index($tipe = '', $id = 0)
    {
        $id = (int) $id;

        if ($tipe === 'premium' || $tipe === 'game') {
            return redirect()->to(base_url('pesan/' . $tipe . '/' . $id));
        }

        if ($tipe === 'saldo') {
            $item = (new ConvertSaldoModel())->find($id);
            if (! $item) {
                return redirect()->to(base_url('convert-saldo'));
            }
            $namaItem = $item['judul'];
            $pesan    = 'bang mau order convert saldo ____ ke ____ jumlah ____';
        } elseif ($tipe === 'jasa') {
            $item = (new JasaBalikinModel())->find($id);
            if (! $item) {
                return redirect()->to(base_url('jasa-balikin-akun'));
            }
            $namaItem = $item['judul'];
            $pesan    = 'bang mau order jasa balikin akun ____';
        } else {
            return redirect()->to(base_url());
        }

        // Catat pesanan masuk ke arsip (dikelola admin di menu Pesanan)
        (new PesananModel())->insert([
            'jenis'      => $tipe,
            'keterangan' => $namaItem,
            'status'     => 'Konfirmasi',
        ]);

        return view('order_wa', [
            'judul'    => 'Diarahkan ke WhatsApp',
            'namaItem' => $namaItem,
            'pesan'    => $pesan,
            'linkWA'   => link_whatsapp($pesan),
        ]);
    }
}
