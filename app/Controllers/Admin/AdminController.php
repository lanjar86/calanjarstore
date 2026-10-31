<?php

namespace App\Controllers\Admin;

use App\Controllers\TokoController;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Security\Exceptions\SecurityException;

/**
 * Induk semua halaman admin (dulu: admin/includes/auth.php).
 *
 * _remap() dipanggil CodeIgniter sebelum setiap method controller, jadi di sinilah
 * semua halaman admin dijaga: wajib login + token CSRF untuk setiap form POST.
 */
abstract class AdminController extends TokoController
{
    public function _remap($method, ...$params)
    {
        if (! session()->get('admin_id')) {
            return redirect()->to(base_url('admin/login'));
        }

        if (strtolower($this->request->getMethod()) === 'post') {
            try {
                service('security')->verify($this->request);
            } catch (SecurityException $e) {
                return redirect()->back()->with('galat', 'Sesi formulir sudah kedaluwarsa, silakan ulangi.');
            }
        }

        if (! method_exists($this, $method)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->{$method}(...$params);
    }
}
