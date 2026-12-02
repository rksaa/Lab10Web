<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$db = new Database();
$daftar = $db->fetchAll(
    "SELECT id_barang, nama, kategori, harga_beli, harga_jual, stok
     FROM data_barang ORDER BY id_barang DESC"
);
?>
<h2>Data Barang</h2>
<a class="btn" href="<?= BASE_URL ?>/barang/tambah">Tambah Barang</a>
<div class="tabel-wrap">
<table class="data">
    <thead>
        <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="7">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $b): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($b['nama']) ?></td>
            <td><?= e($b['kategori']) ?></td>
            <td>Rp <?= number_format($b['harga_beli'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($b['harga_jual'], 0, ',', '.') ?></td>
            <td><?= (int)$b['stok'] ?></td>
            <td class="aksi">
                <a class="btn btn-warn" href="<?= BASE_URL ?>/barang/ubah?id=<?= (int)$b['id_barang'] ?>">Ubah</a>
                <form method="post" action="<?= BASE_URL ?>/barang/hapus" onsubmit="return confirm('Hapus barang ini?');">
                    <?= Form::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$b['id_barang'] ?>">
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>