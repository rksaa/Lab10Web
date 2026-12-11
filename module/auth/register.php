<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

if (Auth::check()) {
    redirect('dashboard/index');
}

$values = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = $_POST;
    if (!Form::csrfValid()) {
        http_response_code(403);
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $nama       = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
        $email      = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $password   = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';

        if ($nama === '' || strlen($nama) > 100) {
            $errors['nama'] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors['email'] = 'Masukkan email yang valid.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        } elseif ($password !== $konfirmasi) {
            $errors['konfirmasi'] = 'Konfirmasi password tidak sama.';
        }

        if (!$errors) {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $errors['email'] = 'Email sudah terdaftar.';
            } else {
                try {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $db->registerUser($nama, $email, $hash);
                    flash('ok', 'Registrasi berhasil. Silakan login.');
                    redirect('auth/login');
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() !== 1062) throw $e;   // 1062 = email duplikat
                    $errors['email'] = 'Email sudah terdaftar.';
                }
            }
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<form method="post" class="form-auth">
    <?= Form::csrfField() ?>

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= e($values['nama'] ?? '') ?>" required>
    <?php if (isset($errors['nama'])): ?><div class="error"><?= e($errors['nama']) ?></div><?php endif; ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($values['email'] ?? '') ?>" required>
    <?php if (isset($errors['email'])): ?><div class="error"><?= e($errors['email']) ?></div><?php endif; ?>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>
    <?php if (isset($errors['password'])): ?><div class="error"><?= e($errors['password']) ?></div><?php endif; ?>

    <label for="konfirmasi">Konfirmasi Password</label>
    <input type="password" id="konfirmasi" name="konfirmasi" minlength="8" required>
    <?php if (isset($errors['konfirmasi'])): ?><div class="error"><?= e($errors['konfirmasi']) ?></div><?php endif; ?>

    <button type="submit">Daftar</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>