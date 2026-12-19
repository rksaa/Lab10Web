<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // error dilempar sebagai exception
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- Method umum (prepared statement) ---------- */

    // Untuk SQL tanpa input pengguna
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // SELECT: mengembalikan array of rows
    public function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // SELECT: satu baris (atau null)
    public function fetchOne($sql, $types = "", $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    // INSERT/UPDATE/DELETE: mengembalikan jumlah baris yang terpengaruh
    public function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    /* ---------- Latihan 3: tabel users ---------- */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
        /* ---------- Pengayaan C: tabel artikel ---------- */

    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, a.dibuat, k.nama AS kategori
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikel($id)
    {
        return $this->fetchOne(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?",
            "i", [$id]
        );
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        );
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", "i", [$id]);
    }
    /* ---------- Praktikum 11: autentikasi ---------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }
        /* ---------- Praktikum 12: API ---------- */

    // Semua artikel lengkap dengan isi dan nama kategori (untuk JSON)
    public function getAllArticles()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.isi, a.kategori_id, k.nama AS kategori,
                    a.status, a.tag, a.dibuat
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    // ID dari INSERT terakhir pada koneksi ini
    public function getLastId()
    {
        return $this->conn->insert_id;
    }
    public function close()
    {
        $this->conn->close();
    }
}
    