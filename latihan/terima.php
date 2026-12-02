<?php
require_once __DIR__ . '/../class/Form.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Halaman ini hanya menerima data dari form_input.php.");
}
if (!Form::csrfValid()) {
    http_response_code(403);
    exit("Token keamanan tidak valid.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Diterima</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="padding:20px">
<h2>Data yang Diterima</h2>
<table class="data">
    <tr><th>Field</th><th>Nilai</th></tr>
    <?php foreach ($_POST as $nama => $nilai): ?>
        <?php if ($nama === "csrf" || $nama === "pass") continue; ?>
        <tr>
            <td><?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <?php
                // checkbox mengirim array (bisa lebih dari satu nilai)
                $teks = is_array($nilai) ? implode(", ", array_filter($nilai, "is_scalar")) : $nilai;
                echo nl2br(htmlspecialchars($teks, ENT_QUOTES, "UTF-8"));
                ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<p><em>Password tidak ditampilkan kembali.</em></p>
<a href="form_input.php">Kembali ke form</a>
</body>
</html>