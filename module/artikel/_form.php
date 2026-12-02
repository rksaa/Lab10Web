<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

const TAG_PILIHAN = [
    "PHP" => "PHP", "MySQL" => "MySQL", "HTML" => "HTML", "CSS" => "CSS", "JavaScript" => "JavaScript",
];

// Daftar kategori untuk dropdown: [id => nama]
function daftarKategori(Database $db)
{
    return array_column($db->fetchAll("SELECT id, nama FROM kategori ORDER BY nama"), "nama", "id");
}

function buatFormArtikel(array $kategori, array $values = [], array $errors = [])
{
    $form = new Form("", "Simpan");
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori_id", "Kategori", "select", $kategori, ["required" => true]);
    $form->addField("status", "Status", "radio", ["draft" => "Draft", "terbit" => "Terbit"],
        ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", TAG_PILIHAN);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

// Mengembalikan [data_bersih, daftar_error]
function validasiArtikel(array $in, array $kategori)
{
    $s = fn($k) => is_string($in[$k] ?? null) ? trim($in[$k]) : '';
    $tag = is_array($in['tag'] ?? null) ? array_values(array_filter($in['tag'], 'is_string')) : [];
    $data = [
        'judul' => $s('judul'), 'kategori_id' => $s('kategori_id'),
        'status' => $s('status'), 'tag' => $tag, 'isi' => $s('isi'),
    ];
    $errors = [];

    if ($data['judul'] === '' || strlen($data['judul']) > 150) {
        $errors['judul'] = 'Judul wajib diisi (maksimal 150 karakter).';
    }
    if (!array_key_exists($data['kategori_id'], $kategori)) {
        $errors['kategori_id'] = 'Pilih kategori yang tersedia.';
    }
    if (!in_array($data['status'], ['draft', 'terbit'], true)) {
        $errors['status'] = 'Pilih status artikel.';
    }
    if (array_diff($data['tag'], array_keys(TAG_PILIHAN))) {
        $errors['tag'] = 'Tag tidak valid.';
    }
    if ($data['isi'] === '') {
        $errors['isi'] = 'Isi artikel wajib diisi.';
    }
    return [$data, $errors];
}