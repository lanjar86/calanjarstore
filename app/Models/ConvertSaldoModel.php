<?php

namespace App\Models;

use CodeIgniter\Model;

class ConvertSaldoModel extends Model
{
    protected $table            = 'convert_saldo';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false; // kolom dibuat_pada diisi otomatis oleh database
    protected $allowedFields    = ['judul', 'info_rate', 'minimal', 'catatan'];
}
