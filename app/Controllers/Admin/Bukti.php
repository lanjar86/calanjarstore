<?php

namespace App\Controllers\Admin;

use App\Models\PesananModel;

/** Menampilkan bukti pembayaran (privat, hanya admin yang sudah login). */
class Bukti extends AdminController
{
    public function lihat($id = 0)
    {
        $row  = (new PesananModel())->find((int) $id);
        $nama = $row['bukti_bayar'] ?? '';
        $path = $nama ? WRITEPATH . 'uploads_bukti/' . basename($nama) : '';

        if (! $nama || ! is_file($path)) {
            return $this->response->setStatusCode(404)->setBody('Bukti pembayaran tidak ditemukan.');
        }

        $mime = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';

        return $this->response
            ->setContentType($mime)
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($path));
    }
}
