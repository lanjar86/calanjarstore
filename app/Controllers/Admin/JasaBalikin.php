<?php

namespace App\Controllers\Admin;

use App\Models\JasaBalikinModel;

/** Kelola layanan Jasa Balikin Akun (dulu: admin/jasa_balikin.php). */
class JasaBalikin extends AdminController
{
    public function index()
    {
        return view('admin/jasa_balikin', [
            'judul'        => 'Jasa Balikin Akun',
            'halamanAktif' => 'jasa',
            'data'         => (new JasaBalikinModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function simpan()
    {
        (new JasaBalikinModel())->update((int) $this->request->getPost('id'), [
            'judul'        => trim((string) $this->request->getPost('judul')),
            'proses_kerja' => trim((string) $this->request->getPost('proses_kerja')),
            'harga'        => trim((string) $this->request->getPost('harga')),
            'garansi'      => trim((string) $this->request->getPost('garansi')),
            'catatan'      => trim((string) $this->request->getPost('catatan')),
        ]);

        return redirect()->to(base_url('admin/jasa-balikin'))->with('pesan', 'Berhasil disimpan.');
    }
}
