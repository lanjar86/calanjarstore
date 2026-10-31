<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table            = 'pesanan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false; // kolom dibuat_pada diisi otomatis oleh database
    protected $allowedFields    = ['jenis', 'keterangan', 'nama_pelanggan', 'status', 'kode_pesanan', 'no_wa', 'jumlah', 'total', 'bukti_bayar'];
}
