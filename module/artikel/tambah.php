<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$db = new Database();
$kategori = daftarKategori($db);
$values = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = $_POST;
    if (!Form::csrfValid()) {
        http_response_code(403);
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiArtikel($_POST, $kategori);
        if (!$errors) {
            $db->insertArtikel($data['judul'], (int)$data['kategori_id'], $data['status'],
                implode(',', $data['tag']), $data['isi']);
            flash('ok', 'Artikel berhasil ditambahkan.');
            redirect('artikel/index');
        }
    }
}
$form = buatFormArtikel($kategori, $values, $errors);
?>
<h2>Tambah Artikel</h2>
<?php if (!$kategori): ?>
    <div class="alert gagal">Belum ada kategori. <a href="<?= BASE_URL ?>/kategori/tambah">Tambah kategori</a> terlebih dahulu.</div>
<?php endif; ?>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/artikel/index">Kembali ke daftar</a></p>