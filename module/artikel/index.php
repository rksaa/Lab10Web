<?php defined('APP') or exit('Akses langsung tidak diizinkan.'); ?>
<h2>Daftar Artikel</h2>
<a class="btn" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
<p><label for="keyword">Cari artikel</label>
<input type="text" id="keyword" placeholder="Ketik judul..." autocomplete="off"></p>
<p id="status" aria-live="polite">Memuat data...</p>
<div class="tabel-wrap" style="min-height:720px">
<table class="data">
    <thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr></thead>
    <tbody id="article-list" data-base="<?= BASE_URL ?>"></tbody>
</table>
</div>
<nav id="pagination" style="flex-direction:row;width:auto;align-items:center"></nav>

<template id="tpl-hapus">
    <form method="post" action="<?= BASE_URL ?>/artikel/hapus" onsubmit="return confirm('Hapus artikel ini?');">
        <?= Form::csrfField() ?>
        <input type="hidden" name="id">
        <button type="submit" class="btn-danger">Hapus</button>
    </form>
</template>
<script src="<?= BASE_URL ?>/assets/js/artikel-list.js" defer></script>