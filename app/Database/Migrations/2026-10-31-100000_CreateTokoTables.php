<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

/**
 * Struktur database Calanjar Store (dulu: database/database.sql).
 *
 * Aman dijalankan di database lama yang sudah berisi data:
 * createTable(..., true) = "CREATE TABLE IF NOT EXISTS", tabel yang sudah ada tidak diubah.
 */
class CreateTokoTables extends Migration
{
    private function id(): array
    {
        return ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true];
    }

    private function dibuat(): array
    {
        return ['type' => 'DATETIME', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')];
    }

    public function up()
    {
        // ---- admin ----
        $this->forge->addField([
            'id'       => $this->id(),
            'username' => ['type' => 'VARCHAR', 'constraint' => 50],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('admin', true);

        // ---- aplikasi_premium ----
        $this->forge->addField([
            'id'           => $this->id(),
            'kode'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'deskripsi'    => ['type' => 'TEXT', 'null' => true],
            'durasi'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'metode_login' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'harga'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'garansi'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'gambar'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'dibuat_pada'  => $this->dibuat(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('aplikasi_premium', true);

        // ---- akun_game ----
        $this->forge->addField([
            'id'          => $this->id(),
            'kode'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_game'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'rank_akun'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'skin_hero'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'server'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'harga'       => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'garansi'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'gambar'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'dibuat_pada' => $this->dibuat(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('akun_game', true);

        // ---- convert_saldo ----
        $this->forge->addField([
            'id'        => $this->id(),
            'judul'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'info_rate' => ['type' => 'TEXT', 'null' => true],
            'minimal'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'catatan'   => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('convert_saldo', true);

        // ---- jasa_balikin ----
        $this->forge->addField([
            'id'           => $this->id(),
            'judul'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'proses_kerja' => ['type' => 'TEXT', 'null' => true],
            'harga'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'garansi'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'catatan'      => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('jasa_balikin', true);

        // ---- testimoni ----
        $this->forge->addField([
            'id'          => $this->id(),
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'pesan'       => ['type' => 'TEXT'],
            'rating'      => ['type' => 'TINYINT', 'constraint' => 4, 'default' => 5],
            'dibuat_pada' => $this->dibuat(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('testimoni', true);

        // ---- faq ----
        $this->forge->addField([
            'id'         => $this->id(),
            'pertanyaan' => ['type' => 'VARCHAR', 'constraint' => 255],
            'jawaban'    => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('faq', true);

        // ---- pesanan (kolom pembayaran QRIS ditambahkan di migrasi berikutnya) ----
        $this->forge->addField([
            'id'             => $this->id(),
            'jenis'          => ['type' => 'VARCHAR', 'constraint' => 30],
            'keterangan'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'nama_pelanggan' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Konfirmasi'],
            'dibuat_pada'    => $this->dibuat(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pesanan', true);
    }

    public function down()
    {
        foreach (['pesanan', 'faq', 'testimoni', 'jasa_balikin', 'convert_saldo', 'akun_game', 'aplikasi_premium', 'admin'] as $tabel) {
            $this->forge->dropTable($tabel, true);
        }
    }
}
