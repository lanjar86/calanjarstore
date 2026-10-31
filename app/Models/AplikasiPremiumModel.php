<?php

namespace App\Models;

use CodeIgniter\Model;

class AplikasiPremiumModel extends Model
{
    protected $table            = 'aplikasi_premium';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false; // kolom dibuat_pada diisi otomatis oleh database
    protected $allowedFields    = ['kode', 'nama', 'deskripsi', 'durasi', 'metode_login', 'harga', 'stok', 'garansi', 'gambar'];
}
