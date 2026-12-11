<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

// Route ini juga dijaga di index.php; pemeriksaan ganda ini sengaja dibuat.
Auth::requireRole('admin');

$db = new Database();
$daftar = $db->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id");
?>
<h2>Kelola Pengguna</h2>
<p>Halaman ini hanya dapat dibuka oleh role admin.</p>
<table class="data">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $u): ?>
        <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= e($u['nama']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['role']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>