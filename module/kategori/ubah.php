<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$db = new Database();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$kategori = $id !== false ? $db->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]) : null;

if (!$kategori) {
    http_response_code(404);
    echo '<h2>Kategori tidak ditemukan</h2><a class="btn" href="' . BASE_URL . '/kategori/index">Kembali</a>';
    return;
}

$values = $kategori;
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
        } elseif ($db->fetchOne("SELECT id FROM kategori WHERE nama = ? AND id <> ?", "si", [$nama, $id])) {
            $errors['nama'] = 'Nama kategori sudah ada.';
        } else {
            $db->execute("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
            flash('ok', 'Kategori berhasil diubah.');
            redirect('kategori/index');
        }
    }
}
$form = new Form("", "Simpan Perubahan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Ubah Kategori</h2>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/kategori/index">Kembali ke daftar</a></p>