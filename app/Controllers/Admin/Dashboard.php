<?php

namespace App\Controllers\Admin;

use App\Models\AkunGameModel;
use App\Models\AplikasiPremiumModel;
use App\Models\PesananModel;

class Dashboard extends AdminController
{
    public function index()
    {
        $pesanan = new PesananModel();

        return view('admin/dashboard', [
            'judul'          => 'Dashboard',
            'halamanAktif'   => 'dashboard',
            'totalPremium'   => (new AplikasiPremiumModel())->countAllResults(),
            'totalGame'      => (new AkunGameModel())->countAllResults(),
            'pesananMasuk'   => $pesanan->whereNotIn('status', ['Selesai', 'Ditolak'])->countAllResults(),
            'pesananSelesai' => $pesanan->whereIn('status', ['Selesai', 'Ditolak'])->countAllResults(),
            'pesananTerbaru' => $pesanan->orderBy('id', 'DESC')->findAll(6),
        ]);
    }
}
