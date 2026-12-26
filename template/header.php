<?php defined('APP') or exit('Akses langsung tidak diizinkan.'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
    <?php [$tipe, $pesan] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert <?= $tipe === 'ok' ? 'ok' : 'gagal' ?>"><?= e($pesan) ?></div>
    <?php endif; ?>
