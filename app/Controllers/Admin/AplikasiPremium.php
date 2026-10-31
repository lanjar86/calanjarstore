<?php

namespace App\Controllers\Admin;

use App\Libraries\UploadFoto;
use App\Models\AplikasiPremiumModel;

/** Kelola Aplikasi Premium (dulu: admin/aplikasi_premium.php). */
class AplikasiPremium extends AdminController
{
    private function halaman(?array $editData = null)
    {
        return view('admin/aplikasi_premium', [
            'judul'        => 'Aplikasi Premium',
            'halamanAktif' => 'premium',
            'editData'     => $editData,
            'produk'       => (new AplikasiPremiumModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function index()
    {
        return $this->halaman();
    }

    public function edit($id = 0)
    {
        return $this->halaman((new AplikasiPremiumModel())->find((int) $id));
    }

    public function simpan()
    {
        $id        = (int) $this->request->getPost('id');
        $fotoLama  = trim((string) $this->request->getPost('foto_lama'));
        $data      = [
            'kode'         => trim((string) $this->request->getPost('kode')),
            'nama'         => trim((string) $this->request->getPost('nama')),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
            'durasi'       => trim((string) $this->request->getPost('durasi')),
            'metode_login' => trim((string) $this->request->getPost('metode_login')),
            'harga'        => (int) $this->request->getPost('harga'),
            'stok'         => (int) $this->request->getPost('stok'),
            'garansi'      => trim((string) $this->request->getPost('garansi')),
            'gambar'       => UploadFoto::simpan($this->request->getFile('gambar'), $fotoLama ?: null),
        ];

        $model = new AplikasiPremiumModel();
        if ($id > 0) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to(base_url('admin/aplikasi-premium'))->with('pesan', 'Produk berhasil disimpan.');
    }

    public function hapus($id = 0)
    {
        $model = new AplikasiPremiumModel();
        $row   = $model->find((int) $id);
        if ($row) {
            UploadFoto::hapus($row['gambar'] ?? null);
            $model->delete((int) $id);
        }

        return redirect()->to(base_url('admin/aplikasi-premium'))->with('pesan', 'Produk berhasil dihapus.');
    }
}
