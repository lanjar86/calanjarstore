<?php

namespace App\Controllers\Admin;

use App\Controllers\TokoController;
use App\Models\AdminModel;
use CodeIgniter\Security\Exceptions\SecurityException;

/** Login & logout admin (dulu: admin/login.php & admin/logout.php). */
class Auth extends TokoController
{
    public function login()
    {
        if (session()->get('admin_id')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        return view('admin/login', ['error' => session()->getFlashdata('error') ?? '']);
    }

    public function masuk()
    {
        try {
            service('security')->verify($this->request);
        } catch (SecurityException $e) {
            return redirect()->to(base_url('admin/login'))->with('error', 'Sesi formulir kedaluwarsa, silakan ulangi.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $admin = (new AdminModel())->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            session()->regenerate(); // cegah session fixation
            session()->set([
                'admin_id'       => $admin['id'],
                'admin_username' => $admin['username'],
            ]);

            return redirect()->to(base_url('admin/dashboard'));
        }

        return redirect()->to(base_url('admin/login'))->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('admin/login'));
    }
}
