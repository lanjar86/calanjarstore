<?php

namespace App\Controllers;

use App\Models\AkunGameModel;

class AkunGame extends TokoController
{
    public function index()
    {
        return view('akun_game/index', [
            'judul'  => 'Akun Game',
            'produk' => (new AkunGameModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function detail($id = 0)
    {
        $g = (new AkunGameModel())->find((int) $id);
        if (! $g) {
            return redirect()->to(base_url('akun-game'));
        }

        return view('akun_game/detail', [
            'judul' => $g['nama_game'],
            'g'     => $g,
        ]);
    }
}
