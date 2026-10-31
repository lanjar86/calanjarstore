<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data awal Calanjar Store (dulu: bagian INSERT di database.sql).
 * Aman dijalankan berulang: tiap tabel hanya diisi jika masih kosong.
 *
 * Jalankan:  php spark db:seed DatabaseSeeder
 * Admin bawaan: username "admin", password "admin123" (SEGERA ganti setelah login pertama!)
 */
class DatabaseSeeder extends Seeder
{
    private function kosong(string $tabel): bool
    {
        return $this->db->table($tabel)->countAllResults() === 0;
    }

    public function run()
    {
        if ($this->kosong('admin')) {
            $this->db->table('admin')->insert([
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
            ]);
        }

        if ($this->kosong('aplikasi_premium')) {
            $this->db->table('aplikasi_premium')->insertBatch([
                ['kode' => 'NP001', 'nama' => 'Netflix Premium 1 Bulan', 'deskripsi' => 'Akun sharing 1 profil, kualitas Ultra HD 4K.', 'durasi' => '1 Bulan', 'metode_login' => 'Login akun / Sharing profil', 'harga' => 25000, 'stok' => 10, 'garansi' => 'Garansi full 30 hari'],
                ['kode' => 'SP002', 'nama' => 'Spotify Premium 1 Bulan', 'deskripsi' => 'Upgrade akun sendiri / family plan.', 'durasi' => '1 Bulan', 'metode_login' => 'Invite Family / Upgrade akun sendiri', 'harga' => 15000, 'stok' => 15, 'garansi' => 'Garansi full 30 hari'],
                ['kode' => 'CN003', 'nama' => 'Canva Pro 1 Bulan', 'deskripsi' => 'Akses semua fitur premium Canva.', 'durasi' => '1 Bulan', 'metode_login' => 'Invite email', 'harga' => 10000, 'stok' => 20, 'garansi' => 'Garansi selama masa aktif'],
            ]);
        }

        if ($this->kosong('akun_game')) {
            $this->db->table('akun_game')->insertBatch([
                ['kode' => 'AG001', 'nama_game' => 'Mobile Legends', 'deskripsi' => 'Akun Mythic, koleksi skin lengkap.', 'rank_akun' => 'Mythic', 'skin_hero' => '50+ Skin Epic/Legend', 'server' => 'Asia', 'harga' => 350000, 'stok' => 3, 'garansi' => 'Garansi 3x24 jam'],
                ['kode' => 'AG002', 'nama_game' => 'Free Fire', 'deskripsi' => 'Akun full skin bundle + koleksi senjata.', 'rank_akun' => 'Grandmaster', 'skin_hero' => 'Bundle lengkap', 'server' => 'Indonesia', 'harga' => 200000, 'stok' => 5, 'garansi' => 'Garansi 3x24 jam'],
                ['kode' => 'AG003', 'nama_game' => 'Genshin Impact', 'deskripsi' => 'AR 55, banyak karakter 5 bintang.', 'rank_akun' => 'AR 55', 'skin_hero' => '10+ Karakter 5 bintang', 'server' => 'Asia', 'harga' => 500000, 'stok' => 2, 'garansi' => 'Garansi 3x24 jam'],
            ]);
        }

        if ($this->kosong('convert_saldo')) {
            $this->db->table('convert_saldo')->insert([
                'judul'     => 'Convert Saldo DANA / OVO / GoPay / ShopeePay',
                'info_rate' => 'Rate mengikuti update harian, chat admin untuk rate terbaru',
                'minimal'   => 'Minimal convert Rp 20.000',
                'catatan'   => 'Proses 5-15 menit setelah pembayaran dikonfirmasi',
            ]);
        }

        if ($this->kosong('jasa_balikin')) {
            $this->db->table('jasa_balikin')->insert([
                'judul'        => 'Jasa Balikin Akun Game / Sosmed',
                'proses_kerja' => 'Kirim detail akun & bukti kepemilikan ke admin, proses pengecekan dan pemulihan akun',
                'harga'        => 'Mulai Rp 50.000 (tergantung tingkat kesulitan)',
                'garansi'      => 'Garansi uang kembali jika gagal',
                'catatan'      => 'Proses 1-3 hari kerja tergantung kasus',
            ]);
        }

        if ($this->kosong('testimoni')) {
            $this->db->table('testimoni')->insertBatch([
                ['nama' => 'Rizky A.', 'pesan' => 'Prosesnya cepat banget, order Netflix langsung dikirim kurang dari 5 menit!', 'rating' => 5],
                ['nama' => 'Dewi S.', 'pesan' => 'Akun ML nya sesuai deskripsi, adminnya juga ramah dan fast respon.', 'rating' => 5],
                ['nama' => 'Fajar P.', 'pesan' => 'Convert saldo aman dan ratenya bersaing dibanding tempat lain.', 'rating' => 4],
            ]);
        }

        if ($this->kosong('faq')) {
            $this->db->table('faq')->insertBatch([
                ['pertanyaan' => 'Bagaimana cara order?', 'jawaban' => 'Pilih produk/layanan yang diinginkan, klik tombol ORDER, kamu akan diarahkan ke WhatsApp dengan template chat otomatis. Tinggal kirim dan tunggu balasan admin.'],
                ['pertanyaan' => 'Apakah ada garansi?', 'jawaban' => 'Ya, setiap produk dan layanan memiliki garansi sesuai keterangan pada masing-masing halaman detail produk.'],
                ['pertanyaan' => 'Metode pembayaran apa saja?', 'jawaban' => 'Pembayaran mengikuti instruksi yang diberikan admin melalui chat WhatsApp setelah order dikonfirmasi.'],
                ['pertanyaan' => 'Berapa lama proses pengiriman?', 'jawaban' => 'Untuk aplikasi premium & akun game biasanya instant setelah pembayaran. Untuk jasa balikin akun & convert saldo mengikuti keterangan pada halaman layanan.'],
            ]);
        }
    }
}
