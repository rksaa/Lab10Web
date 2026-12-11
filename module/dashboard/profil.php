<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

$user = Auth::user();
?>
<h2>Profil Saya</h2>
<table class="data" style="max-width:500px">
    <tr><th>Nama</th><td><?= e($user['nama']) ?></td></tr>
    <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
    <tr><th>Role</th><td><?= e($user['role']) ?></td></tr>
</table>