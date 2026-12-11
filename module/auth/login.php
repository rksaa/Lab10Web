<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

if (Auth::check()) {
    redirect('dashboard/index');
}

$email = '';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Form::csrfValid()) {
        http_response_code(403);
        $pesan = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $email    = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && $user['password_hash'] !== '' && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);   // cegah session fixation
            $_SESSION['user'] = [          // jangan simpan password atau hash di session
                'id'    => (int)$user['id'],
                'nama'  => $user['nama'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ];
            redirect('dashboard/index');
        }
        // Pesan sengaja sama untuk email salah maupun password salah
        $pesan = 'Email atau password tidak sesuai.';
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ''): ?><div class="alert gagal"><?= e($pesan) ?></div><?php endif; ?>
<form method="post" class="form-auth">
    <?= Form::csrfField() ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>