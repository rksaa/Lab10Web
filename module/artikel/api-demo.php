<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');
require_once __DIR__ . '/_form.php';

$db = new Database();
$kategori = daftarKategori($db);
?>
<h2>Daftar Artikel dari API</h2>
<p>
    Status:
    <?= Auth::check() ? 'login sebagai ' . e(Auth::user()['nama']) : 'belum login (hanya dapat membaca data)' ?>
</p>

<div id="daftar-artikel" aria-live="polite"
     data-api="<?= BASE_URL ?>/api/artikel.php"
     data-csrf="<?= e(Form::csrfToken()) ?>">
    Data akan dimuat...
</div>

<h3>Tambah Artikel (tanpa reload)</h3>
<form id="form-artikel" class="form-auth">
    <label for="judul">Judul</label>
    <input type="text" id="judul" required>

    <label for="kategori_id">Kategori</label>
    <select id="kategori_id" required>
        <option value="">-- pilih --</option>
        <?php foreach ($kategori as $kid => $knama): ?>
            <option value="<?= (int)$kid ?>"><?= e($knama) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="status">Status</label>
    <select id="status">
        <option value="draft">Draft</option>
        <option value="terbit">Terbit</option>
    </select>

    <label for="isi">Isi</label>
    <textarea id="isi" rows="4" required></textarea>

    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>