<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Form::csrfValid()) {
    flash('gagal', 'Penghapusan harus lewat tombol Hapus.');
    redirect('artikel/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    flash('gagal', 'ID artikel tidak valid.');
    redirect('artikel/index');
}

$db = new Database();
$n = $db->deleteArtikel($id);
flash($n > 0 ? 'ok' : 'gagal', $n > 0 ? 'Artikel berhasil dihapus.' : 'Artikel tidak ditemukan.');
redirect('artikel/index');  