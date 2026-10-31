<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use Throwable;

/**
 * Upload foto produk dari form admin (dulu: proses_upload_foto() di config.php).
 */
class UploadFoto
{
    /**
     * Return: nama file baru jika ada upload baru yang valid,
     * atau $fotoLama jika tidak ada upload baru / upload ditolak.
     */
    public static function simpan(?UploadedFile $file, ?string $fotoLama = null): ?string
    {
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $fotoLama; // tidak ada file baru, pertahankan foto lama
        }
        if (! $file->isValid()) {
            return $fotoLama; // upload gagal, jangan ubah foto lama
        }

        $izinkanTipe = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime        = (string) $file->getMimeType();

        if (! isset($izinkanTipe[$mime])) {
            return $fotoLama; // bukan gambar yang valid
        }
        if ($file->getSize() > 3 * 1024 * 1024) { // maksimal 3 MB
            return $fotoLama;
        }

        $dir = FCPATH . config('Toko')->dirFotoProduk;
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $namaBaru = 'produk_' . uniqid() . '_' . time() . '.' . $izinkanTipe[$mime];

        try {
            $file->move($dir, $namaBaru);
        } catch (Throwable $e) {
            log_message('error', 'Upload foto produk gagal: ' . $e->getMessage());

            return $fotoLama;
        }

        // hapus foto lama supaya tidak menumpuk file sampah
        self::hapus($fotoLama);

        return $namaBaru;
    }

    /** Hapus file foto produk dari disk (aman: hanya nama file, tanpa path). */
    public static function hapus(?string $namaFile): void
    {
        if (! $namaFile) {
            return;
        }
        $path = FCPATH . config('Toko')->dirFotoProduk . basename($namaFile);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
