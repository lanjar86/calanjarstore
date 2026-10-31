<?php

namespace App\Controllers;

use App\Models\FaqModel;
use App\Models\TestimoniModel;

/** Halaman pendukung: Cara Order, Testimoni, FAQ, Garansi, Kontak. */
class Halaman extends TokoController
{
    public function caraOrder()
    {
        return view('halaman/cara_order', ['judul' => 'Cara Order']);
    }

    public function testimoni()
    {
        return view('halaman/testimoni', [
            'judul' => 'Testimoni',
            'testi' => (new TestimoniModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function faq()
    {
        return view('halaman/faq', [
            'judul' => 'FAQ',
            'faq'   => (new FaqModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function garansi()
    {
        return view('halaman/garansi', ['judul' => 'Garansi']);
    }

    public function kontak()
    {
        return view('halaman/kontak', ['judul' => 'Kontak']);
    }
}
