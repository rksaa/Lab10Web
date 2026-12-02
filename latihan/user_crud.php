<?php
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = "";
$values = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!Form::csrfValid()) {
            $pesan = "Token keamanan tidak valid.";
        } elseif (isset($_POST["hapus_id"])) {
            // Hapus user
            $id = filter_var($_POST["hapus_id"], FILTER_VALIDATE_INT);
            $pesan = ($id !== false && $db->deleteUser($id))
                ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            // Tambah user
            $values = $_POST;
            $nama  = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
            $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email)
                        ? "Data berhasil disimpan." : "Data gagal disimpan.";
                    $values = [];
                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage());
                    $pesan = "Data gagal disimpan (email mungkin sudah terdaftar).";
                }
            }
        }
    }

    $users = $db->getAllUsers();
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
    $users = [];
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->setValues($values);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Latihan 3 - Class Database</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="padding:20px">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert <?= strpos($pesan, "berhasil") !== false ? "ok" : "gagal" ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>
<?php $form->displayForm(); ?>

<h3>Daftar User</h3>
<table class="data" style="max-width:600px">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u["id"] ?></td>
            <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <form method="post" style="margin:0" onsubmit="return confirm('Hapus data ini?');">
                    <?= Form::csrfField() ?>
                    <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>