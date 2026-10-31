<?php

namespace App\Controllers\Admin;

use App\Libraries\UploadFoto;
use App\Models\AkunGameModel;

/** Kelola Akun Game (dulu: admin/akun_game.php). */
class AkunGame extends AdminController
{
    private function halaman(?array $editData = null)
    {
        return view('admin/akun_game', [
            'judul'        => 'Akun Game',
            'halamanAktif' => 'game',
            'editData'     => $editData,
            'produk'       => (new AkunGameModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function index()
    {
        return $this->halaman();
    }

    public function edit($id = 0)
    {
        return $this->halaman((new AkunGameModel())->find((int) $id));
    }

    public function simpan()
    {
        $id       = (int) $this->request->getPost('id');
        $fotoLama = trim((string) $this->request->getPost('foto_lama'));
        $data     = [
            'kode'      => trim((string) $this->request->getPost('kode')),
            'nama_game' => trim((string) $this->request->getPost('nama_game')),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'rank_akun' => trim((string) $this->request->getPost('rank')),
            'skin_hero' => trim((string) $this->request->getPost('skin_hero')),
            'server'    => trim((string) $this->request->getPost('server')),
            'harga'     => (int) $this->request->getPost('harga'),
            'stok'      => (int) $this->request->getPost('stok'),
            'garansi'   => trim((string) $this->request->getPost('garansi')),
            'gambar'    => UploadFoto::simpan($this->request->getFile('gambar'), $fotoLama ?: null),
        ];

        $model = new AkunGameModel();
        if ($id > 0) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to(base_url('admin/akun-game'))->with('pesan', 'Akun berhasil disimpan.');
    }

    public function hapus($id = 0)
    {
        $model = new AkunGameModel();
        $row   = $model->find((int) $id);
        if ($row) {
            UploadFoto::hapus($row['gambar'] ?? null);
            $model->delete((int) $id);
        }

        return redirect()->to(base_url('admin/akun-game'))->with('pesan', 'Akun berhasil dihapus.');
    }
}
