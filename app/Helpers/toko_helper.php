<?php

/**
 * Fungsi bantu Calanjar Store (dulu ada di config.php).
 * Dimuat otomatis oleh TokoController ($helpers = [..., 'toko']).
 */

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('nama_toko')) {
    function nama_toko(): string
    {
        return config('Toko')->namaToko;
    }
}

/** Bangun link WhatsApp dengan template chat otomatis sesuai jenis produk. */
if (! function_exists('link_whatsapp')) {
    function link_whatsapp(string $pesan): string
    {
        return 'https://wa.me/' . config('Toko')->nomorWa . '?text=' . rawurlencode($pesan);
    }
}

/** Nama class CSS badge, mis. "Menunggu Verifikasi" -> "st-Menunggu-Verifikasi". */
if (! function_exists('kelas_status')) {
    function kelas_status($status): string
    {
        return 'st-' . preg_replace('/[^A-Za-z0-9]+/', '-', (string) $status);
    }
}

/**
 * URL gambar produk. Jika produk belum punya foto, kembalikan null
 * supaya halaman bisa fallback ke ikon emoji.
 */
if (! function_exists('gambar_url')) {
    function gambar_url($namaFile): ?string
    {
        if (empty($namaFile)) {
            return null;
        }
        return base_url(config('Toko')->dirFotoProduk . ltrim((string) $namaFile, '/'));
    }
}

/** Normalisasi nomor WhatsApp ke format 628xxxxxxxx; null jika tidak valid. */
if (! function_exists('normalisasi_wa')) {
    function normalisasi_wa($v): ?string
    {
        $d = preg_replace('/\D+/', '', (string) $v);
        if (strpos($d, '0') === 0) {
            $d = '62' . substr($d, 1);
        } elseif (strpos($d, '8') === 0) {
            $d = '62' . $d;
        }
        return preg_match('/^628\d{7,12}$/', $d) ? $d : null;
    }
}
