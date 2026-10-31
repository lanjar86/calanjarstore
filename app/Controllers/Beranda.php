<?php

namespace App\Controllers;

use App\Models\AkunGameModel;
use App\Models\AplikasiPremiumModel;

class Beranda extends TokoController
{
    public function index()
    {
        // Beberapa produk unggulan untuk ditampilkan di beranda
        return view('beranda', [
            'judul'        => 'Beranda',
            'halamanAktif' => 'beranda',
            'premium'      => (new AplikasiPremiumModel())->orderBy('id', 'DESC')->findAll(3),
            'game'         => (new AkunGameModel())->orderBy('id', 'DESC')->findAll(3),
        ]);
    }
}
