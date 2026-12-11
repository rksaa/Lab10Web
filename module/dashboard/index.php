<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user['nama']) ?>.</p>
<p>Email: <?= e($user['email']) ?></p>
<p>Role: <?= e($user['role']) ?></p>
<p>
    <a class="btn" href="<?= BASE_URL ?>/dashboard/profil">Lihat Profil</a>
    <a class="btn" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
</p>