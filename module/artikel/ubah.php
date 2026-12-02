<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$db = new Database();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$artikel = $id !== false ? $db->getArtikel($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo '<h2>Artikel tidak ditemukan</h2><a class="btn" href="' . BASE_URL . '/artikel/index">Kembali</a>';
    return;
}

$kategori = daftarKategori($db);
$values = $artikel;
$values['tag'] = $artikel['tag'] === '' ? [] : explode(',', $artikel['tag']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = $_POST;
    if (!Form::csrfValid()) {
        http_response_code(403);
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiArtikel($_POST, $kategori);
        if (!$errors) {
            $db->updateArtikel($id, $data['judul'], (int)$data['kategori_id'], $data['status'],
                implode(',', $data['tag']), $data['isi']);
            flash('ok', 'Artikel berhasil diubah.');
            redirect('artikel/index');
        }
    }
}
$form = buatFormArtikel($kategori, $values, $errors);
?>
<h2>Ubah Artikel</h2>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/artikel/index">Kembali ke daftar</a></p>