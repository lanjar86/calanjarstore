<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan toko Calanjar Store (dulu: define(...) di config.php).
 * Bisa ditimpa lewat file .env, contoh:  toko.nomorWa = 6281234567890
 */
class Toko extends BaseConfig
{
    public string $namaToko = 'Calanjar Store';

    // GANTI dengan nomor WhatsApp admin (format 62xxxx tanpa +)
    public string $nomorWa = '6281234567890';

    // Gambar QRIS milik toko (relatif terhadap folder public/)
    public string $qrisImage = 'assets/img/qris.png';

    // Folder foto produk (relatif terhadap folder public/)
    public string $dirFotoProduk = 'assets/uploads/produk/';

    // Maksimal ukuran bukti pembayaran (byte) = 5 MB
    public int $buktiMaxBytes = 5242880;

    // Status pesanan. Pembayaran diverifikasi MANUAL oleh pemilik toko;
    // sistem tidak pernah mengubah status ke "Lunas" secara otomatis.
    public const STATUS_MENUNGGU_BAYAR = 'Menunggu Pembayaran';
    public const STATUS_MENUNGGU_VERIF = 'Menunggu Verifikasi';
    public const STATUS_LUNAS          = 'Lunas';
    public const STATUS_DITOLAK        = 'Ditolak';
}
