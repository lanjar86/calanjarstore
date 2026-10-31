<?php

namespace App\Controllers;

use App\Models\AplikasiPremiumModel;

class AplikasiPremium extends TokoController
{
    public function index()
    {
        return view('aplikasi_premium/index', [
            'judul'  => 'Aplikasi Premium',
            'produk' => (new AplikasiPremiumModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function detail($id = 0)
    {
        $p = (new AplikasiPremiumModel())->find((int) $id);
        if (! $p) {
            return redirect()->to(base_url('aplikasi-premium'));
        }

        return view('aplikasi_premium/detail', [
            'judul' => $p['nama'],
            'p'     => $p,
        ]);
    }
}
