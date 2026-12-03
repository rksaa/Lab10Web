# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| **Nama** | Riksa Siddiq Alrizki |
| **NIM** | 312510015 |
| **Kelas** | I253A |
| **Program Studi** | Teknik Informatika |
| **Mata Kuliah** | Pemrograman Web |
| **Topik** | Class, Object, Class Library (Form dan Database), dan Routing |

## 1. Deskripsi Project
Project ini menerapkan konsep OOP pada PHP dan menyusunnya menjadi kerangka aplikasi modular:

- **Class dan object**: class `Mobil`, `Mahasiswa`, dan `Produk` dengan constructor, method, dan visibility.
- **Class library**: class `Form` (membuat form dinamis) dan class `Database` (koneksi dan operasi data dengan prepared statement).
- **Framework modular**: `index.php` sebagai front controller, route dengan whitelist, template bersama (header, sidebar, footer), halaman 404, dan URL rewrite lewat `.htaccess`.
- **Tugas integrasi**: CRUD Data Barang dari praktikum sebelumnya dipindahkan ke struktur modular.
- **Pengayaan**: modul Artikel (form dengan validasi server-side) dan modul Kategori.

## 2. Kebutuhan Perangkat
- XAMPP (Apache dan MySQL/MariaDB), PHP 8.1 atau lebih baru dengan ekstensi `mysqli`
- Apache dengan modul `mod_rewrite` aktif dan `AllowOverride All`
- Visual Studio Code, Google Chrome, serta Git dan GitHub

## 3. Instalasi dan Konfigurasi

### 3.1 Menjalankan aplikasi
1. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Start **Apache** dan **MySQL** di XAMPP Control Panel.
3. Pada `C:\xampp\apache\conf\httpd.conf`, pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diawali tanda `#`, dan blok `<Directory "C:/xampp/htdocs">` memakai `AllowOverride All`. Restart Apache jika ada perubahan.
4. Pastikan file `.htaccess` ada di folder `Lab10Web` dan nilai `RewriteBase` sama dengan nama folder (`/Lab10Web/`).
5. Buat database (langkah 3.2), lalu buka `http://localhost/Lab10Web/`.

### 3.2 Konfigurasi database
Buka phpMyAdmin, tab **SQL**, lalu jalankan:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan_oop;

-- Latihan 3
CREATE TABLE IF NOT EXISTS users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Tugas integrasi: salin tabel data_barang dari praktikum sebelumnya (database latihan1)
CREATE TABLE IF NOT EXISTS data_barang LIKE latihan1.data_barang;
INSERT INTO data_barang SELECT * FROM latihan1.data_barang;

-- Pengayaan: kategori dan artikel
CREATE TABLE IF NOT EXISTS kategori (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(150) NOT NULL,
    kategori_id INT NOT NULL,
    status      ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
    tag         VARCHAR(255) NOT NULL DEFAULT '',
    isi         TEXT NOT NULL,
    dibuat      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

INSERT INTO kategori (nama) VALUES ('Teknologi'), ('Pendidikan'), ('Berita');
```

Koneksi diatur pada `config.php` (default XAMPP: user `root`, tanpa password, database `latihan_oop`). Jangan mengunggah kredensial database produksi ke repository publik.

## 4. Struktur Folder
```
Lab10Web/
├── .htaccess                  # URL rewrite ke index.php
├── config.php                 # konfigurasi koneksi database
├── index.php                  # front controller dan router (whitelist)
├── class/
│   ├── Form.php               # class library Form
│   └── Database.php           # class library Database
├── module/
│   ├── barang/                # index, tambah, ubah, hapus, _form
│   ├── artikel/               # index, tambah, ubah, hapus, _form
│   └── kategori/              # index, tambah, ubah
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   └── css/style.css
├── latihan/                   # latihan di luar router
│   ├── mobil.php
│   ├── mahasiswa.php
│   ├── form_input.php
│   ├── terima.php
│   ├── tes_koneksi.php
│   ├── user_crud.php
│   └── produk.php
└── screenshots/               # hasil pengujian
```

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Gerbang utama aplikasi dan pengelola routing |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library yang digunakan kembali |
| `module/` | Halaman atau fitur yang dikelompokkan per modul |
| `template/` | Komponen layout bersama |
| `.htaccess` | Aturan URL rewrite pada Apache |

## 5. Daftar Route
Route dibaca dari `PATH_INFO` dengan pola `/<modul>/<halaman>`. Route di luar daftar ini menghasilkan **HTTP 404**.

| Route | File | Keterangan |
|---|---|---|
| `/barang/index` (bawaan) | module/barang/index.php | Daftar barang |
| `/barang/tambah` | module/barang/tambah.php | Tambah barang |
| `/barang/ubah?id=N` | module/barang/ubah.php | Ubah barang |
| `/barang/hapus` | module/barang/hapus.php | Hapus barang (hanya POST) |
| `/artikel/index` | module/artikel/index.php | Daftar artikel |
| `/artikel/tambah` | module/artikel/tambah.php | Tambah artikel |
| `/artikel/ubah?id=N` | module/artikel/ubah.php | Ubah artikel |
| `/artikel/hapus` | module/artikel/hapus.php | Hapus artikel (hanya POST) |
| `/kategori/index` | module/kategori/index.php | Daftar kategori |
| `/kategori/tambah` | module/kategori/tambah.php | Tambah kategori |
| `/kategori/ubah?id=N` | module/kategori/ubah.php | Ubah kategori |

## 6. Langkah Praktikum dan Hasil

### 6.1 Latihan 1: Class dan Object
Class `Mobil` memakai property `private`, constructor dengan nilai bawaan, serta method `gantiWarna()` dan `tampilkanInfo()`.

**Hasil `latihan/mobil.php`.** `$mobilA` memakai nilai bawaan (BMW, Biru). Setelah `gantiWarna("Merah")` hanya `$mobilA` yang berubah, sedangkan `$mobilB` (Toyota, Hijau) tetap. Ini menunjukkan dua object dari class yang sama bersifat independen.

![Hasil mobil.php](screenshots/1.png)

**Hasil `latihan/mahasiswa.php`.** Class `Mahasiswa` memiliki property `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`. Tiga object dibuat, lalu hanya `$mhs2` yang dipindah ke Teknik Komputer. Dua object lainnya tidak berubah.

![Hasil mahasiswa.php](screenshots/2.png)

### 6.2 Latihan 2: Class Form
Class `Form` menyimpan definisi field lalu mencetaknya lewat `displayForm()`. Versi yang dibuat mendukung tipe `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, `date`, dan `number`, atribut `required`, nilai default, isi ulang data, pesan error per field, dan token CSRF.

**Form input mahasiswa** (`latihan/form_input.php`): semua jenis input tampil. Tanggal lahir memakai input `date`, agama memiliki nilai default Islam, dan alamat memiliki nilai default.

![Form input mahasiswa](screenshots/3.png)

**Atribut `required`.** Mengirim form dengan field wajib kosong ditolak oleh browser dengan pesan "Please fill out this field."

![Validasi required pada form](screenshots/4.png)

**Halaman penerima POST** (`latihan/terima.php`): data yang dikirim ditampilkan kembali dengan `htmlspecialchars()`. Checkbox hobi yang dicentang lebih dari satu dikirim sebagai array dan ditampilkan digabung. Password sengaja tidak ditampilkan kembali.

![Halaman penerima data form](screenshots/5.png)

### 6.3 Latihan 3: Class Database
Class `Database` mengelola koneksi (konfigurasi dibaca dari `config.php`) dan menyediakan method `getAllUsers()`, `insertUser()`, dan `deleteUser()` yang memakai prepared statement. Jika koneksi gagal, class melempar `RuntimeException` dengan pesan umum tanpa membuka detail error.

**Uji koneksi** (`latihan/tes_koneksi.php`):

![Koneksi database berhasil](screenshots/6.png)

**Tambah data** (`latihan/user_crud.php`): data tersimpan dan muncul pada daftar user.

![Data berhasil disimpan](screenshots/7.png)

**Data gagal disimpan.** Kolom `email` bersifat `UNIQUE`, sehingga email yang sama ditolak. Aplikasi tidak error, menampilkan pesan gagal, dan isi form tidak hilang.

![Data gagal disimpan karena email duplikat](screenshots/8.png)

**Hapus data**:

![Data berhasil dihapus](screenshots/9.png)

**Mengapa input tidak boleh langsung digabung ke string SQL?** Input yang digabung langsung dapat disisipi perintah SQL (SQL injection), misalnya `' OR '1'='1` atau `'; DROP TABLE users;--`. Prepared statement memisahkan struktur query dari nilai, sehingga input diperlakukan sebagai data, bukan kode SQL.

### 6.4 Tugas Integrasi: Framework Modular
CRUD Data Barang dipindahkan ke `module/barang/`. Seluruh halaman memakai template bersama, `index.php` bertindak sebagai front controller, route diperiksa dengan whitelist, dan `.htaccess` membuat URL tidak perlu memuat `index.php`.

Alur kerja: browser mengirim request, Apache menerapkan rewrite ke `index.php`, router membaca `PATH_INFO` dan memeriksa whitelist, template header dimuat, modul dijalankan (memakai `Form` dan `Database`), template footer dimuat, lalu HTML dikirim ke browser.

**Halaman utama** (`http://localhost/Lab10Web/`): daftar barang tampil sebagai route bawaan. Alamat tanpa `index.php` membuktikan `.htaccess` bekerja. Menu sidebar yang sedang dibuka ditandai aktif.

![Halaman daftar barang](screenshots/10.png)

**Tambah barang.** Form dibuat dengan class `Form`, data divalidasi di server, dan setelah tersimpan pengguna diarahkan ke daftar dengan pesan sukses.

![Barang berhasil ditambahkan](screenshots/11.png)

**Halaman 404.** Route di luar whitelist (`/admin/rahasia`) tidak memuat file apa pun dan menampilkan 404 dengan template yang sama.

![Halaman 404](screenshots/12.png)

### 6.5 Latihan Pengayaan

**A. Class `Produk`** (`latihan/produk.php`): property `kode`, `nama`, `harga`, `stok` bersifat private. Perubahan hanya lewat `ubahHarga()` dan `tambahStok()` yang menolak nilai tidak valid (harga negatif atau tambahan stok 0).

![Hasil class Produk](screenshots/13.png)

**Visibility private.** Mengakses `$p->stok` langsung dari luar class menghasilkan *Fatal error: Cannot access private property*.

![Error saat mengakses property private](screenshots/14.png)

**B dan C. Modul Artikel.** Form artikel memiliki judul, kategori (dropdown dari database), status (radio, bawaan Draft), tag (checkbox), dan isi. Validasi dilakukan di sisi server dan pesan error ditampilkan tanpa menghilangkan data yang sudah diisi. Operasi baca, tambah, ubah, dan hapus memakai prepared statement pada class `Database`.

Daftar artikel sebelum ada data:

![Daftar artikel kosong](screenshots/15.png)

Form tambah artikel. Field wajib yang kosong ditolak dengan pesan "Please fill out this field.", status bawaan adalah Draft, dan tag dapat dipilih lebih dari satu:

![Form tambah artikel](screenshots/17.png)

Artikel berhasil ditambahkan:

![Artikel berhasil ditambahkan](screenshots/18.png)

Artikel berhasil diubah (tag bertambah menjadi PHP dan MySQL):

![Artikel berhasil diubah](screenshots/19.png)

**D. Modul Kategori.** Halaman index menampilkan nama kategori dan jumlah artikel di tiap kategori. Menu Kategori ditambahkan pada sidebar, dan route `kategori/index`, `kategori/tambah`, `kategori/ubah` terdaftar di whitelist.

![Daftar kategori](screenshots/20.png)

## 7. Ringkasan Pengujian
| Pengujian | Hasil | Bukti |
|---|---|---|
| Object dari class yang sama bersifat independen | Perubahan satu object tidak memengaruhi object lain | `1.png`, `2.png` |
| Form dinamis dengan semua tipe input | Semua field tampil, nilai default terisi | `3.png` |
| Atribut `required` | Form dengan field kosong ditolak | `4.png` |
| Penerima POST dengan escaping dan checkbox lebih dari satu | Data tampil kembali, hobi digabung | `5.png` |
| Koneksi class Database | Koneksi berhasil | `6.png` |
| Insert, delete, dan data duplikat | Berhasil, berhasil, dan ditolak dengan pesan | `7.png`, `8.png`, `9.png` |
| Routing bawaan dan URL tanpa `index.php` | Daftar barang tampil | `10.png` |
| Tambah barang lewat Form dan Database | Tersimpan dan muncul pesan sukses | `11.png` |
| Route tidak terdaftar | Halaman 404 | `12.png` |
| Visibility `private` | Akses langsung ditolak | `13.png`, `14.png` |
| Modul artikel: tambah dan ubah | Berhasil dengan pesan sukses | `15.png`, `17.png`, `18.png`, `19.png` |
| Modul kategori | Daftar dan jumlah artikel tampil | `20.png` |

## 8. Jawaban Pertanyaan Pemahaman
1. **Class** adalah cetak biru, **object** adalah hasil `new` dari class itu. Contoh: `Mobil` adalah class, `$mobilA` adalah object.
2. **Constructor** (`__construct`) mengisi nilai awal property dan dijalankan otomatis saat object dibuat dengan `new`.
3. `public` dapat diakses dari mana saja, `private` hanya dari class itu sendiri, dan `protected` dari class itu dan turunannya.
4. `$this` menunjuk object yang sedang menjalankan method.
5. File class hanya berisi deklarasi. Class baru bekerja setelah file di-`require` dan object dibuat, sehingga membuka file class tidak menampilkan halaman.
6. Alur class Form: `require_once` file class, `new Form(...)`, `addField(...)` untuk tiap field, lalu `displayForm()` untuk mencetak form.
7. Class Database bertanggung jawab atas koneksi dan operasi data (baca, tambah, ubah, hapus).
8. Konfigurasi dipisahkan agar class dapat dipakai ulang, pengaturan dapat diganti tanpa mengubah kode class, dan kredensial tidak ikut terunggah ke repository publik.
9. **Module** adalah halaman atau fitur yang dikelompokkan per topik, sedangkan **template** adalah layout bersama yang membungkus modul.
10. `index.php` sebagai front controller menerima semua request, membaca path, memilih route, lalu memuat template dan modul.
11. `RewriteCond` mengecualikan file dan folder yang ada, lalu `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan path ke `index.php` sebagai `PATH_INFO`. Flag `QSA` mempertahankan query string seperti `?id=3`.
12. Whitelist membatasi halaman hanya pada route terdaftar sehingga input URL tidak dapat dipakai untuk memanggil file lain.
13. **SQL injection** adalah penyisipan perintah SQL lewat input. Prepared statement memisahkan query dari data sehingga input diperlakukan sebagai nilai, bukan perintah.
14. Alur request: browser mengirim request, Apache menerapkan rewrite ke `index.php`, router membaca path dan mencocokkannya dengan whitelist, template header dimuat, modul dijalankan (memakai Form dan Database), template footer dimuat, lalu HTML dikirim kembali ke browser.

## 9. Kendala dan Solusi
Ganti atau tambahkan sesuai pengalaman sendiri.

| Kendala | Penyebab | Solusi |
|---|---|---|
| URL seperti `/Lab10Web/barang/index` menampilkan "Not Found" dari Apache | File `.htaccess` belum dibuat atau namanya salah (misalnya `.htaccess.txt`) | Membuat file bernama tepat `.htaccess` di folder `Lab10Web` dan memastikan `RewriteBase` sama dengan nama folder |
| Halaman latihan tampil polos tanpa gaya | File `assets/css/style.css` belum dibuat atau path salah | Membuat file CSS di `assets/css/` dan memuat ulang dengan Ctrl + F5 |
| Tabel barang tidak ditemukan pada database baru | Tabel `data_barang` masih berada di database `latihan1` | Menyalin tabel dengan `CREATE TABLE ... LIKE latihan1.data_barang` lalu `INSERT ... SELECT` |
| Data user gagal disimpan | Kolom `email` bersifat `UNIQUE` sehingga email yang sama ditolak | Menangkap exception dan menampilkan pesan gagal tanpa menghilangkan isi form |

## 10. Catatan Keamanan
- Router memakai whitelist route dan tidak menyusun path file dari input URL.
- Semua query yang menerima input memakai prepared statement (`bind_param`).
- Seluruh keluaran HTML di-escape dengan `htmlspecialchars()`.
- Operasi tambah, ubah, dan hapus memakai metode POST dengan token CSRF dan validasi di server.
- Detail error koneksi database hanya dicatat ke log dan tidak ditampilkan kepada pengguna.
- File modul dan template menolak akses langsung lewat konstanta `APP`.
