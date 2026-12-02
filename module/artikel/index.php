<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$db = new Database();
$daftar = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a class="btn" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
<div class="tabel-wrap">
<table class="data">
    <thead>
        <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="7">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $a): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($a['judul']) ?></td>
            <td><?= e($a['kategori']) ?></td>
            <td><span class="badge <?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
            <td><?= e(str_replace(',', ', ', $a['tag'])) ?></td>
            <td><?= e(substr($a['dibuat'], 0, 10)) ?></td>
            <td class="aksi">
                <a class="btn btn-warn" href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a['id'] ?>">Ubah</a>
                <form method="post" action="<?= BASE_URL ?>/artikel/hapus" onsubmit="return confirm('Hapus artikel ini?');">
                    <?= Form::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>