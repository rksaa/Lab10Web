<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

// Hapus hanya lewat POST + token CSRF, bukan lewat URL biasa (GET).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Form::csrfValid()) {
    flash('gagal', 'Penghapusan harus lewat tombol Hapus.');
    redirect('barang/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    flash('gagal', 'ID barang tidak valid.');
    redirect('barang/index');
}

$db = new Database();
$n = $db->execute("DELETE FROM data_barang WHERE id_barang = ?", "i", [$id]);
flash($n > 0 ? 'ok' : 'gagal', $n > 0 ? 'Barang berhasil dihapus.' : 'Barang tidak ditemukan.');
redirect('barang/index');