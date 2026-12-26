<?php
define('APP', true);
session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Auth.php';
// Dipakai ulang agar aturan validasi sama dengan halaman web: validasiArtikel(), daftarKategori()
require_once __DIR__ . '/../module/artikel/_form.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function kirim($status, array $data)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Membaca body JSON dari request
function bacaJson()
{
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirim(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
    return $input;
}

// Angka/boolean pada JSON diubah ke string agar cocok dengan validasiArtikel()
function normalisasi(array $in)
{
    foreach (['judul', 'isi', 'kategori_id', 'status'] as $k) {
        if (isset($in[$k]) && is_scalar($in[$k])) {
            $in[$k] = (string)$in[$k];
        }
    }
    return $in;
}

// Merapikan satu baris database menjadi bentuk JSON
function rapikan(array $a)
{
    $a['id'] = (int)$a['id'];
    if (isset($a['kategori_id'])) $a['kategori_id'] = (int)$a['kategori_id'];
    $a['tag'] = ($a['tag'] ?? '') === '' ? [] : explode(',', $a['tag']);
    return $a;
}

$method   = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    // Operasi yang mengubah data: wajib login dan token CSRF
    if ($method !== 'GET') {
        if (!Auth::check()) {
            kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!is_string($token) || !hash_equals(Form::csrfToken(), $token)) {
            kirim(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
        }
    }

    // ID resource lewat query string: api/artikel.php?id=5
    $id = null;
    if (isset($_GET['id'])) {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            kirim(400, ['success' => false, 'message' => 'ID tidak valid']);
        }
    }

    $db = new Database();

    /* ---------- GET: daftar atau satu artikel ---------- */
        if ($method === 'GET') {
        if ($id === null) {
            $semua = $db->getAllArticles();
            if (!Auth::check()) {
                $semua = array_values(array_filter($semua, fn($a) => $a['status'] === 'terbit'));
            }
            kirim(200, ['success' => true, 'data' => array_map('rapikan', $semua)]);
        }
        $artikel = $db->getArtikel($id);
        if (!$artikel || (!Auth::check() && $artikel['status'] !== 'terbit')) {
            kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }
        kirim(200, ['success' => true, 'data' => rapikan($artikel)]);
    }

    /* ---------- POST: tambah artikel ---------- */
    if ($method === 'POST') {
        $input = normalisasi(bacaJson()) + ['status' => 'draft'];   // status opsional
        [$data, $errors] = validasiArtikel($input, daftarKategori($db));
        if ($errors) {
            kirim(400, ['success' => false, 'message' => reset($errors), 'errors' => $errors]);
        }
        $db->insertArtikel($data['judul'], (int)$data['kategori_id'], $data['status'],
            implode(',', $data['tag']), $data['isi']);
        kirim(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan', 'id' => $db->getLastId()]);
    }

    /* ---------- PUT, PATCH, DELETE: wajib memakai ?id= ---------- */
    if ($id === null) {
        kirim(400, ['success' => false, 'message' => 'ID wajib diisi (api/artikel.php?id=5)']);
    }
    $lama = $db->getArtikel($id);
    if (!$lama) {
        kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
    }

    if ($method === 'DELETE') {
        $db->deleteArtikel($id);
        kirim(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    $input = normalisasi(bacaJson());
    if ($method === 'PATCH') {
        // Ubah sebagian: field yang tidak dikirim memakai nilai lama
        $gabung = [
            'judul' => $lama['judul'], 'kategori_id' => (string)$lama['kategori_id'],
            'status' => $lama['status'], 'isi' => $lama['isi'],
            'tag' => $lama['tag'] === '' ? [] : explode(',', $lama['tag']),
        ];
        $input = array_merge($gabung, array_intersect_key($input, $gabung));
    } else {
        // PUT: ganti seluruh resource (status boleh dikosongkan, bawaan draft)
        $input += ['status' => 'draft'];
    }

    [$data, $errors] = validasiArtikel($input, daftarKategori($db));
    if ($errors) {
        kirim(400, ['success' => false, 'message' => reset($errors), 'errors' => $errors]);
    }
    $db->updateArtikel($id, $data['judul'], (int)$data['kategori_id'], $data['status'],
        implode(',', $data['tag']), $data['isi']);
    kirim(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);

} catch (Throwable $e) {
    error_log($e->getMessage());   // detail hanya ke log, tidak dikirim ke client
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}