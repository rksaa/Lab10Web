<?php
define('APP', true);
session_start();            // harus paling awal, sebelum ada output
ob_start();                 // supaya modul bisa redirect setelah memproses form

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// Fungsi bantu kecil untuk template dan modul
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    while (ob_get_level() > 0) ob_end_clean();
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function flash($tipe, $pesan)
{
    $_SESSION['flash'] = [$tipe, $pesan];
}

$path     = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "barang";
$page     = $segments[1] ?? "index";

// Whitelist route
$routes = [
    "barang/index"     => __DIR__ . "/module/barang/index.php",
    "barang/tambah"    => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"      => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"     => __DIR__ . "/module/barang/hapus.php",
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",   // Praktikum 12
    "kategori/index"   => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah"  => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"    => __DIR__ . "/module/kategori/ubah.php",
    // Praktikum 11
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
];

// Route yang hanya boleh dibuka setelah login
$protectedRoutes = [
    "dashboard/index", "dashboard/profil",
    "barang/tambah", "barang/ubah", "barang/hapus",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "kategori/tambah", "kategori/ubah",
];

// Route yang hanya boleh dibuka role admin
$adminRoutes = ["admin/kelola"];

$routeKey = $module . "/" . $page;

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";
if (count($segments) <= 2 && isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo '<div class="alert gagal">Terjadi kesalahan pada database.</div>';
    } catch (RuntimeException $e) {
        http_response_code(500);
        echo '<div class="alert gagal">' . e($e->getMessage()) . '</div>';
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<a class="btn" href="' . BASE_URL . '/barang/index">Kembali</a>';
}
include __DIR__ . "/template/footer.php";