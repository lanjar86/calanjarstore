<?php
// Panggil ini di paling atas setiap halaman admin (setelah config.php) untuk memastikan sudah login.
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/login.php'));
    exit;
}
