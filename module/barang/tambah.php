<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$values = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = $_POST;
    if (!Form::csrfValid()) {
        http_response_code(403);
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiBarang($_POST);
        if (!$errors) {
            $db = new Database();
            $db->execute(
                "INSERT INTO data_barang (nama, kategori, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?)",
                "ssiii",
                [$data['nama'], $data['kategori'], (int)$data['harga_beli'], (int)$data['harga_jual'], (int)$data['stok']]
            );
            flash('ok', 'Barang berhasil ditambahkan.');
            redirect('barang/index');
        }
    }
}
$form = buatFormBarang($values, $errors);
?>
<h2>Tambah Barang</h2>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/barang/index">Kembali ke daftar</a></p>