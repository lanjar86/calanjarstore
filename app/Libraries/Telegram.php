<?php

namespace App\Libraries;

use CURLFile;
use Throwable;

/**
 * Notifikasi pesanan via Telegram Bot API (dulu: includes/telegram.php).
 *
 * - Konfigurasi dibaca dari file .env (TELEGRAM_BOT_TOKEN, TELEGRAM_CHAT_ID);
 *   tidak pernah dikirim ke browser.
 * - Pengiriman dari server (PHP + cURL), tanpa library tambahan & tanpa layanan berbayar.
 * - Token tidak pernah ditulis ke log / pesan error (lihat bersihkanLog()).
 * - Kegagalan Telegram TIDAK boleh menggagalkan pesanan pelanggan.
 */
class Telegram
{
    public function __construct()
    {
        helper('toko'); // rupiah()
    }

    // ======================================================
    // 1. KONFIGURASI & LOG AMAN
    // ======================================================

    /** Kembalikan ['token'=>..., 'chat'=>...] jika valid, atau null jika belum diisi / formatnya salah. */
    public function konfigurasi(): ?array
    {
        $token = trim((string) env('TELEGRAM_BOT_TOKEN', ''));
        $chat  = trim((string) env('TELEGRAM_CHAT_ID', ''));

        if (! preg_match('/^\d{5,}:[A-Za-z0-9_-]{30,}$/', $token)) {
            return null; // placeholder "isi_token..." otomatis ditolak
        }
        if (! preg_match('/^(-?\d{5,}|@[A-Za-z0-9_]{5,})$/', $chat)) {
            return null;
        }

        return ['token' => $token, 'chat' => $chat];
    }

    public function siap(): bool
    {
        return $this->konfigurasi() !== null;
    }

    /** Hapus token (dan pola mirip token) dari teks sebelum dicatat / ditampilkan. */
    public function bersihkanLog($teks): string
    {
        $teks = (string) $teks;
        $cfg  = $this->konfigurasi();
        if ($cfg) {
            $teks = str_replace($cfg['token'], '[TOKEN]', $teks);
        }
        $teks = preg_replace('/bot\d{5,}:[A-Za-z0-9_-]{20,}/', 'bot[TOKEN]', $teks);
        $teks = preg_replace('/\d{5,}:[A-Za-z0-9_-]{30,}/', '[TOKEN]', $teks);

        return $teks;
    }

    public function log($pesan): void
    {
        log_message('error', '[telegram] ' . $this->bersihkanLog($pesan));
    }

    // ======================================================
    // 2. PEMANGGIL API TELEGRAM (cURL)
    // ======================================================

    /**
     * Panggil satu metode Telegram Bot API.
     * Return: ['ok'=>bool, 'kode'=>int (HTTP, 0 = gagal terhubung), 'deskripsi'=>string, 'hasil'=>mixed]
     */
    public function request(string $metode, array $params = []): array
    {
        $cfg = $this->konfigurasi();
        if (! $cfg) {
            return ['ok' => false, 'kode' => 0, 'deskripsi' => 'Konfigurasi Telegram belum diisi atau formatnya belum benar di file .env.', 'hasil' => null];
        }
        if (! function_exists('curl_init')) {
            return ['ok' => false, 'kode' => 0, 'deskripsi' => 'Ekstensi cURL PHP belum aktif (aktifkan extension=curl di php.ini).', 'hasil' => null];
        }
        if (! preg_match('/^[A-Za-z]+$/', $metode)) {
            return ['ok' => false, 'kode' => 0, 'deskripsi' => 'Nama metode tidak valid.', 'hasil' => null];
        }

        $ch = curl_init('https://api.telegram.org/bot' . $cfg['token'] . '/' . $metode);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $params,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 12,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $raw   = curl_exec($ch);
        $errno = curl_errno($ch);
        $kode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false) {
            $d = 'Gagal terhubung ke Telegram (kode cURL ' . $errno . ').';
            if ($errno === 60 || $errno === 77) {
                $d .= ' Sertifikat SSL server lokal belum terpasang; lihat panduan di README_TELEGRAM.md.';
            }

            return ['ok' => false, 'kode' => 0, 'deskripsi' => $d, 'hasil' => null];
        }

        $json = json_decode($raw, true);
        if (! is_array($json)) {
            return ['ok' => false, 'kode' => $kode, 'deskripsi' => 'Respons Telegram tidak dapat dibaca (HTTP ' . $kode . ').', 'hasil' => null];
        }

        return [
            'ok'        => ! empty($json['ok']),
            'kode'      => $kode,
            'deskripsi' => $this->bersihkanLog($json['description'] ?? ''),
            'hasil'     => $json['result'] ?? null,
        ];
    }

    /** Tes koneksi: memanggil getMe (tidak mengirim apa pun ke chat). */
    public function tesKoneksi(): array
    {
        return $this->request('getMe');
    }

    /** Kirim pesan teks biasa (tanpa parse_mode, supaya input pelanggan tidak bisa merusak format). */
    public function kirimPesan(string $teks): array
    {
        $cfg = $this->konfigurasi();
        if (! $cfg) {
            return $this->request('sendMessage'); // mengembalikan pesan konfigurasi
        }

        return $this->request('sendMessage', [
            'chat_id'                  => $cfg['chat'],
            'text'                     => $teks,
            'disable_web_page_preview' => 'true',
        ]);
    }

    /**
     * Kirim foto bukti pembayaran dengan sendPhoto + caption.
     * Jika dimensi gambar ditolak Telegram sebagai foto (mis. screenshot sangat panjang),
     * otomatis dikirim sebagai dokumen supaya bukti tetap sampai.
     */
    public function kirimFoto(string $pathFile, string $caption): array
    {
        $cfg = $this->konfigurasi();
        if (! $cfg) {
            return $this->request('sendPhoto');
        }
        if (! is_file($pathFile) || ! is_readable($pathFile)) {
            return ['ok' => false, 'kode' => 0, 'deskripsi' => 'File bukti pembayaran tidak ditemukan di server.', 'hasil' => null];
        }

        $caption = mb_substr($caption, 0, 1000, 'UTF-8'); // batas caption Telegram 1024 karakter
        $info    = @getimagesize($pathFile);
        $mime    = $info['mime'] ?? 'image/jpeg';
        $ext     = ($mime === 'image/png') ? 'png' : 'jpg';

        $sebagaiDokumen = false;
        if ($info) {
            $w = (int) $info[0];
            $h = (int) $info[1];
            if ($w > 0 && $h > 0 && (($w + $h) > 10000 || (max($w, $h) / min($w, $h)) > 20)) {
                $sebagaiDokumen = true; // di luar batas sendPhoto Telegram
            }
        }

        $kirim = function (bool $sebagaiDok) use ($cfg, $pathFile, $mime, $ext, $caption): array {
            return $this->request($sebagaiDok ? 'sendDocument' : 'sendPhoto', [
                'chat_id'                          => $cfg['chat'],
                ($sebagaiDok ? 'document' : 'photo') => new CURLFile($pathFile, $mime, 'bukti-pembayaran.' . $ext),
                'caption'                          => $caption,
            ]);
        };

        $hasil = $kirim($sebagaiDokumen);
        if (! $hasil['ok'] && ! $sebagaiDokumen && $hasil['kode'] === 400) {
            $hasil = $kirim(true); // cadangan: kirim sebagai dokumen
        }

        return $hasil;
    }

    // ======================================================
    // 3. FORMAT & NOTIFIKASI PESANAN
    // ======================================================

    /** Rapikan teks dari pelanggan: buang karakter kontrol (cegah baris palsu) & batasi panjang. */
    public function bersihkanTeks($s, int $maks = 120): string
    {
        $s = preg_replace('/[\x00-\x1F\x7F]+/', ' ', (string) $s);
        $s = trim(preg_replace('/\s{2,}/', ' ', $s));

        return mb_substr($s, 0, $maks, 'UTF-8');
    }

    /** Susun teks notifikasi. $ps = data pesanan (kode_pesanan, nama_pelanggan, no_wa, keterangan, jumlah, total, status, tanggal). */
    public function teksPesanan(array $ps, string $judul = '🔔 PESANAN BARU!'): string
    {
        $status = strtoupper($this->bersihkanTeks($ps['status'] ?? 'Menunggu Verifikasi', 40));

        return $judul . "\n"
            . 'Nama pelanggan: ' . $this->bersihkanTeks($ps['nama_pelanggan'] ?? '-', 100) . "\n"
            . 'Nomor WhatsApp: ' . $this->bersihkanTeks($ps['no_wa'] ?? '-', 25) . "\n"
            . 'Nama produk: ' . $this->bersihkanTeks($ps['keterangan'] ?? '-', 200) . "\n"
            . 'Jumlah: ' . (int) ($ps['jumlah'] ?? 1) . "\n"
            . 'Total harga: ' . rupiah($ps['total'] ?? 0) . "\n"
            . 'Tanggal pemesanan: ' . ($ps['tanggal'] ?? date('d-m-Y H:i')) . " WIB\n"
            . 'Nomor pesanan: ' . $this->bersihkanTeks($ps['kode_pesanan'] ?? '-', 40) . "\n"
            . 'Status: ' . $status;
    }

    /**
     * Kirim notifikasi pesanan baru: (1) pesan teks, (2) foto bukti pembayaran + caption (jika ada).
     * Tidak pernah melempar error ke pemanggil; kegagalan dicatat (tanpa token).
     */
    public function notifikasiPesanan(array $ps, ?string $pathBukti = null): array
    {
        $hasil = ['pesan' => null, 'foto' => null];

        try {
            $hasil['pesan'] = $this->kirimPesan($this->teksPesanan($ps));
            if (! $hasil['pesan']['ok']) {
                $this->log('sendMessage gagal untuk ' . ($ps['kode_pesanan'] ?? '-') . ': ' . $hasil['pesan']['deskripsi']);
            }

            // Jika Telegram sama sekali tidak terjangkau, jangan buang waktu mencoba kirim foto
            if ($pathBukti && ! ($hasil['pesan']['kode'] === 0 && ! $hasil['pesan']['ok'])) {
                $hasil['foto'] = $this->kirimFoto($pathBukti, $this->teksPesanan($ps, '📎 BUKTI PEMBAYARAN'));
                if (! $hasil['foto']['ok']) {
                    $this->log('sendPhoto gagal untuk ' . ($ps['kode_pesanan'] ?? '-') . ': ' . $hasil['foto']['deskripsi']);
                }
            }
        } catch (Throwable $t) {
            $this->log('Error tak terduga: ' . $t->getMessage());
        }

        return $hasil;
    }
}
