<?php

namespace App\Libraries;

/**
 * Pembatas laju (anti-spam) berbasis file (dulu: batasi_laju() di telegram.php).
 * Data disimpan di writable/ratelimit/ (folder privat, bukan bagian dari public/).
 */
class BatasLaju
{
    /**
     * Izinkan maksimal $maks kejadian per $detik detik untuk $kunci.
     * Return true = boleh (dan kejadian dicatat), false = sudah melewati batas.
     */
    public static function izinkan(string $kunci, int $maks, int $detik): bool
    {
        $dir = WRITEPATH . 'ratelimit/';
        if (! is_dir($dir) && ! @mkdir($dir, 0755, true)) {
            return true; // folder tak bisa dibuat: jangan blokir pelanggan asli
        }

        $file = $dir . hash('sha256', $kunci) . '.json';
        $fp   = @fopen($file, 'c+');
        if (! $fp) {
            return true;
        }

        flock($fp, LOCK_EX);
        $waktu = json_decode((string) stream_get_contents($fp), true);
        if (! is_array($waktu)) {
            $waktu = [];
        }

        $now   = time();
        $waktu = array_values(array_filter($waktu, static function ($t) use ($now, $detik) {
            return is_int($t) && $t > $now - $detik;
        }));
        $boleh = count($waktu) < $maks;
        if ($boleh) {
            $waktu[] = $now;
        }

        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($waktu));
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);

        // Bersih-bersih file lama sesekali (±2% request)
        if (mt_rand(1, 50) === 1) {
            foreach ((array) glob($dir . '*.json') as $f) {
                if (@filemtime($f) < $now - 86400) {
                    @unlink($f);
                }
            }
        }

        return $boleh;
    }
}
