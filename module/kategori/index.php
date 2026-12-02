<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$db = new Database();
$daftar = $db->fetchAll(
    "SELECT k.id, k.nama, COUNT(a.id) AS jumlah
     FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id
     GROUP BY k.id, k.nama ORDER BY k.nama"
);
?>
<h2>Kategori</h2>
<a class="btn" href="<?= BASE_URL ?>/kategori/tambah">Tambah Kategori</a>
<table class="data">
    <thead><tr><th>No</th><th>Nama Kategori</th><th>Jumlah Artikel</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="4">Belum ada kategori.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $k): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($k['nama']) ?></td>
            <td><?= (int)$k['jumlah'] ?></td>
            <td class="aksi"><a class="btn btn-warn" href="<?= BASE_URL ?>/kategori/ubah?id=<?= (int)$k['id'] ?>">Ubah</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>