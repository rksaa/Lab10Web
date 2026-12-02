<?php defined('APP') or exit('Akses langsung tidak diizinkan.'); ?>
<nav>
    <a class="<?= $module === 'barang' ? 'active' : '' ?>" href="<?= BASE_URL ?>/barang/index">Data Barang</a>
    <a class="<?= $module === 'artikel' ? 'active' : '' ?>" href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
    <a class="<?= $module === 'kategori' ? 'active' : '' ?>" href="<?= BASE_URL ?>/kategori/index">Kategori</a>
</nav>