<?php
defined('APP') or exit('Akses langsung tidak diizinkan.');

function buatFormBarang(array $values = [], array $errors = [])
{
    $form = new Form("", "Simpan");
    $form->addField("nama", "Nama Barang", "text", [], ["required" => true]);
    $form->addField("kategori", "Kategori", "text", [], ["required" => true]);
    $form->addField("harga_beli", "Harga Beli (Rp)", "number", [], ["required" => true]);
    $form->addField("harga_jual", "Harga Jual (Rp)", "number", [], ["required" => true]);
    $form->addField("stok", "Stok", "number", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

// Mengembalikan [data_bersih, daftar_error]
function validasiBarang(array $in)
{
    $s = fn($k) => is_string($in[$k] ?? null) ? trim($in[$k]) : '';
    $data = [
        'nama' => $s('nama'), 'kategori' => $s('kategori'),
        'harga_beli' => $s('harga_beli'), 'harga_jual' => $s('harga_jual'), 'stok' => $s('stok'),
    ];
    $errors = [];

    if ($data['nama'] === '' || strlen($data['nama']) > 100) {
        $errors['nama'] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if ($data['kategori'] === '' || strlen($data['kategori']) > 50) {
        $errors['kategori'] = 'Kategori wajib diisi (maksimal 50 karakter).';
    }
    foreach (['harga_beli' => 'Harga beli', 'harga_jual' => 'Harga jual', 'stok' => 'Stok'] as $k => $label) {
        if (filter_var($data[$k], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errors[$k] = $label . ' harus berupa bilangan bulat 0 atau lebih.';
        }
    }
    return [$data, $errors];
}