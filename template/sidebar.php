<<?php defined('APP') or exit('Akses langsung tidak diizinkan.'); ?>
<nav>
    <a class="<?= $module === 'barang' ? 'active' : '' ?>" href="<?= BASE_URL ?>/barang/index">Data Barang</a>
    <a class="<?= $module === 'artikel' && !in_array($page, ['tambah', 'api-demo'], true) ? 'active' : '' ?>" href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
    <a class="<?= $module === 'artikel' && $page === 'api-demo' ? 'active' : '' ?>" href="<?= BASE_URL ?>/artikel/api-demo">Demo API Artikel</a>
    <a class="<?= $module === 'kategori' ? 'active' : '' ?>" href="<?= BASE_URL ?>/kategori/index">Kategori</a>
<?php if (Auth::check()): ?>
    <a class="<?= $module === 'dashboard' && $page === 'index' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
    <a class="<?= $module === 'dashboard' && $page === 'profil' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard/profil">Profil</a>
    <a class="<?= $module === 'artikel' && $page === 'tambah' ? 'active' : '' ?>" href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
    <?php if ((Auth::user()['role'] ?? '') === 'admin'): ?>
        <a class="<?= $module === 'admin' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
    <form method="post" action="<?= BASE_URL ?>/auth/logout">
        <?= Form::csrfField() ?>
        <button type="submit" class="linkbtn">Logout (<?= e(Auth::user()['nama']) ?>)</button>
    </form>
<?php else: ?>
    <a class="<?= $module === 'auth' && $page === 'login' ? 'active' : '' ?>" href="<?= BASE_URL ?>/auth/login">Login</a>
    <a class="<?= $module === 'auth' && $page === 'register' ? 'active' : '' ?>" href="<?= BASE_URL ?>/auth/register">Register</a>
<?php endif; ?>
</nav>
