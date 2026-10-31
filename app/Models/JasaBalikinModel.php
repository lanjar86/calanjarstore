<?php

namespace App\Models;

use CodeIgniter\Model;

class JasaBalikinModel extends Model
{
    protected $table            = 'jasa_balikin';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false; // kolom dibuat_pada diisi otomatis oleh database
    protected $allowedFields    = ['judul', 'proses_kerja', 'harga', 'garansi', 'catatan'];
}
