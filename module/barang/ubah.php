<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$db = new Database();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$barang = $id !== false
    ? $db->fetchOne("SELECT nama, kategori, harga_beli, harga_jual, stok FROM data_barang WHERE id_barang = ?", "i", [$id])
    : null;

if (!$barang) {
    http_response_code(404);
    echo '<h2>Barang tidak ditemukan</h2><a class="btn" href="' . BASE_URL . '/barang/index">Kembali</a>';
    return;
}

$values = $barang;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = $_POST;
    if (!Form::csrfValid()) {
        http_response_code(403);
        $errors['umum'] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiBarang($_POST);
        if (!$errors) {
            $db->execute(
                "UPDATE data_barang SET nama = ?, kategori = ?, harga_beli = ?, harga_jual = ?, stok = ? WHERE id_barang = ?",
                "ssiiii",
                [$data['nama'], $data['kategori'], (int)$data['harga_beli'], (int)$data['harga_jual'], (int)$data['stok'], $id]
            );
            flash('ok', 'Barang berhasil diubah.');
            redirect('barang/index');
        }
    }
}
$form = buatFormBarang($values, $errors);
?>
<h2>Ubah Barang</h2>
<?php if (isset($errors['umum'])): ?><div class="alert gagal"><?= e($errors['umum']) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/barang/index">Kembali ke daftar</a></p>