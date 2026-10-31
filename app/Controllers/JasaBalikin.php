<?php

namespace App\Controllers;

use App\Models\JasaBalikinModel;

class JasaBalikin extends TokoController
{
    public function index()
    {
        return view('jasa_balikin', [
            'judul'   => 'Jasa Balikin Akun',
            'layanan' => (new JasaBalikinModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }
}
