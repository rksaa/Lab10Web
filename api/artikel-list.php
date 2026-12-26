<?php
define('APP', true);
session_start();
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();
    $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 100000]]) ?: 1;
    $perPage = 10;
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $from = "FROM artikel a JOIN kategori k ON k.id = a.kategori_id WHERE a.judul LIKE ?";

    $total = (int)$db->fetchOne("SELECT COUNT(*) AS total $from", "s", [$like])['total'];
    $items = $db->fetchAll(
        "SELECT a.id, a.judul, a.status, a.tag, a.dibuat, k.nama AS kategori $from
         ORDER BY a.id DESC LIMIT ? OFFSET ?",
        "sii", [$like, $perPage, ($page - 1) * $perPage]
    );

    echo json_encode(['success' => true, 'data' => $items, 'pagination' => [
        'current_page' => $page, 'per_page' => $perPage,
        'total' => $total, 'total_pages' => (int)ceil($total / $perPage),
    ]]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}