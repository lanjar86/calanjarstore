<?php

namespace App\Models;

use CodeIgniter\Model;

class AkunGameModel extends Model
{
    protected $table            = 'akun_game';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false; // kolom dibuat_pada diisi otomatis oleh database
    protected $allowedFields    = ['kode', 'nama_game', 'deskripsi', 'rank_akun', 'skin_hero', 'server', 'harga', 'stok', 'garansi', 'gambar'];
}
