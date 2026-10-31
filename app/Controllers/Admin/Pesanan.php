<?php

namespace App\Controllers\Admin;

use App\Models\PesananModel;
use Config\Toko;

/** Kelola pesanan (dulu: admin/pesanan.php). */
class Pesanan extends AdminController
{
    /**
     * 4 status pembayaran QRIS + tahap lanjutan/lama (pesanan WhatsApp lama tetap bisa dikelola).
     * "Lunas" hanya bisa diset manual oleh admin; tidak pernah otomatis saat pelanggan upload bukti.
     */
    private function urutanStatus(): array
    {
        return [
            Toko::STATUS_MENUNGGU_BAYAR, Toko::STATUS_MENUNGGU_VERIF, Toko::STATUS_LUNAS, Toko::STATUS_DITOLAK,
            'Konfirmasi', 'Proses', 'Pengiriman', 'Selesai',
        ];
    }

    public function index()
    {
        $tab   = $this->request->getGet('tab') === 'arsip' ? 'arsip' : 'masuk';
        $model = new PesananModel();

        if ($tab === 'arsip') {
            $data = $model->whereIn('status', ['Selesai', 'Ditolak'])->orderBy('id', 'DESC')->findAll();
        } else {
            $data = $model->whereNotIn('status', ['Selesai', 'Ditolak'])->orderBy('id', 'DESC')->findAll();
        }

        return view('admin/pesanan', [
            'judul'        => 'Pesanan',
            'halamanAktif' => 'pesanan',
            'tab'          => $tab,
            'data'         => $data,
            'urutanStatus' => $this->urutanStatus(),
        ]);
    }

    public function status()
    {
        $status = (string) $this->request->getPost('status');
        $id     = (int) $this->request->getPost('id');
        $tab    = $this->request->getPost('tab') === 'arsip' ? 'arsip' : 'masuk';

        if ($id > 0 && in_array($status, $this->urutanStatus(), true)) {
            (new PesananModel())->update($id, ['status' => $status]);
        }

        return redirect()->to(base_url('admin/pesanan?tab=' . $tab));
    }

    public function hapus($id = 0)
    {
        $model = new PesananModel();
        $row   = $model->find((int) $id);
        if ($row) {
            if (! empty($row['bukti_bayar'])) {
                $path = WRITEPATH . 'uploads_bukti/' . basename($row['bukti_bayar']);
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            $model->delete((int) $id);
        }

        return redirect()->to(base_url('admin/pesanan?tab=arsip'));
    }
}
