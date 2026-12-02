<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$db = new Database();
$values = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = $_POST;
    if (!Form::csrfValid()) {
        http_response_code(403);
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $nama = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
        if ($nama === '' || strlen($nama) > 50) {
            $errors['nama'] = 'Nama kategori wajib diisi (maksimal 50 karakter).';
        } elseif ($db->fetchOne("SELECT id FROM kategori WHERE nama = ?", "s", [$nama])) {
            $errors['nama'] = 'Nama kategori sudah ada.';
        } else {
            $db->execute("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
            flash('ok', 'Kategori berhasil ditambahkan.');
            redirect('kategori/index');
        }
    }
}
$form = new Form("", "Simpan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Tambah Kategori</h2>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/kategori/index">Kembali ke daftar</a></p>