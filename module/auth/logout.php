<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

// Logout hanya lewat POST + token CSRF (tombol Logout di sidebar).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Form::csrfValid()) {
    redirect('dashboard/index');
}

$_SESSION = [];                          // hapus data session
if (ini_get("session.use_cookies")) {    // hapus cookie session di browser
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "", time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();                       // hentikan session

session_start();                         // session baru hanya untuk pesan logout
session_regenerate_id(true);
flash('ok', 'Anda sudah logout.');
redirect('auth/login');