<?php

namespace App\Controllers\Admin;

use App\Models\ConvertSaldoModel;

/** Kelola layanan Convert Saldo (dulu: admin/convert_saldo.php). */
class ConvertSaldo extends AdminController
{
    public function index()
    {
        return view('admin/convert_saldo', [
            'judul'        => 'Convert Saldo',
            'halamanAktif' => 'saldo',
            'data'         => (new ConvertSaldoModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function simpan()
    {
        (new ConvertSaldoModel())->update((int) $this->request->getPost('id'), [
            'judul'     => trim((string) $this->request->getPost('judul')),
            'info_rate' => trim((string) $this->request->getPost('info_rate')),
            'minimal'   => trim((string) $this->request->getPost('minimal')),
            'catatan'   => trim((string) $this->request->getPost('catatan')),
        ]);

        return redirect()->to(base_url('admin/convert-saldo'))->with('pesan', 'Berhasil disimpan.');
    }
}
