<?php

namespace App\Controllers;

use App\Models\ConvertSaldoModel;

class ConvertSaldo extends TokoController
{
    public function index()
    {
        return view('convert_saldo', [
            'judul'   => 'Convert Saldo',
            'layanan' => (new ConvertSaldoModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }
}
