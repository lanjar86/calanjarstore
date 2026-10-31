<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Kolom pemesanan & pembayaran QRIS pada tabel `pesanan`
 * (dulu: pastikan_kolom_pesanan() / migrasi_pembayaran_qris.sql).
 * Hanya menambah kolom yang belum ada; data lama tidak berubah.
 */
class TambahKolomPembayaranPesanan extends Migration
{
    public function up()
    {
        $kolom = [
            'kode_pesanan' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'no_wa'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'jumlah'       => ['type' => 'INT', 'constraint' => 11, 'null' => false, 'default' => 1],
            'total'        => ['type' => 'INT', 'constraint' => 11, 'null' => false, 'default' => 0],
            'bukti_bayar'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ];

        foreach ($kolom as $nama => $definisi) {
            if (! $this->db->fieldExists($nama, 'pesanan')) {
                $this->forge->addColumn('pesanan', [$nama => $definisi]);
            }
        }

        // Status lama "Pembayaran" (khusus pesanan QRIS) = sekarang "Menunggu Verifikasi".
        // Pesanan WhatsApp lama tidak disentuh.
        $this->db->table('pesanan')
            ->where('status', 'Pembayaran')
            ->where('kode_pesanan IS NOT NULL', null, false)
            ->update(['status' => 'Menunggu Verifikasi']);
    }

    public function down()
    {
        foreach (['kode_pesanan', 'no_wa', 'jumlah', 'total', 'bukti_bayar'] as $nama) {
            if ($this->db->fieldExists($nama, 'pesanan')) {
                $this->forge->dropColumn('pesanan', $nama);
            }
        }
    }
}
