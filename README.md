# Lab10Web - Praktikum 11: Autentikasi dan Manajemen Sesi PHP

| | |
|---|---|
| **Nama** | Riksa Siddiq Alrizki |
| **NIM** | 312510015 |
| **Kelas** | I253A |
| **Program Studi** | Teknik Informatika |
| **Mata Kuliah** | Pemrograman Web |
| **Branch** | `praktikum-11` |
| **Topik** | Registrasi, login, logout, session, dan hak akses |

## 1. Deskripsi Project
Praktikum 11 melanjutkan base project Praktikum 10 (class library `Form` dan `Database`, front controller `index.php`, routing whitelist, modul, dan template). Fitur autentikasi ditambahkan ke kerangka yang sama tanpa membuat aplikasi baru:

- **Registrasi** pengguna dengan validasi dan password yang di-hash (`password_hash()`).
- **Login** dengan `password_verify()` dan `session_regenerate_id(true)`.
- **Logout** yang menghapus data session dan cookie session.
- **Pembatasan akses**: halaman yang mengubah data hanya dapat dibuka setelah login, dan route admin hanya untuk role `admin`.
- **Navigasi dinamis** pada sidebar sesuai status login.

Dokumentasi Praktikum 10 (class Form, class Database, modul barang, artikel, kategori) berada pada branch `main`.

## 2. Perubahan pada Base Project Praktikum 10
| File | Perubahan |
|---|---|
| `class/Database.php` | Ditambah method `findUserByEmail()` dan `registerUser()` (prepared statement) |
| `class/Auth.php` | **Baru.** Class `Auth` dengan `check()`, `user()`, `requireLogin()`, `requireRole()` |
| `index.php` | Memuat `Auth.php`, menambah route autentikasi, dan menambah `$protectedRoutes` serta `$adminRoutes` |
| `module/auth/` | **Baru.** `register.php`, `login.php`, `logout.php` |
| `module/dashboard/` | **Baru.** `index.php` dan `profil.php` |
| `module/admin/kelola.php` | **Baru.** Halaman pengayaan khusus role admin |
| `template/sidebar.php` | Menu berubah sesuai status login |
| `assets/css/style.css` | Tambahan gaya untuk form autentikasi dan tombol logout |

## 3. Kebutuhan Perangkat
- XAMPP (Apache dan MySQL/MariaDB), PHP 8.1 atau lebih baru dengan ekstensi `mysqli`
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All`
- Visual Studio Code, Google Chrome, Git dan GitHub

## 4. Konfigurasi dan Cara Menjalankan
1. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`, lalu Start **Apache** dan **MySQL**.
2. Pastikan koneksi pada `config.php` sesuai (default: user `root`, tanpa password, database `latihan_oop`).
3. Jalankan perubahan skema tabel `users` di phpMyAdmin (bagian 5).
4. Pastikan file `.htaccess` ada dan `RewriteBase` sama dengan nama folder (`/Lab10Web/`).
5. Buka `http://localhost/Lab10Web/`, lalu buat akun lewat `http://localhost/Lab10Web/auth/register`.

## 5. Perubahan Skema Tabel `users`
Tabel `users` dari Praktikum 10 sudah berisi data uji, sehingga dipakai migrasi yang aman:

```sql
USE latihan_oop;

ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT '',
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Skema akhir:

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, AUTO_INCREMENT | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(120), UNIQUE | Dipakai untuk login |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20), bawaan `user` | `user` atau `admin` |

Akun lama dari Praktikum 10 mendapat hash kosong sehingga tidak dapat dipakai login. Password asli tidak pernah disimpan, dan akun baru dibuat lewat halaman registrasi.

## 6. Struktur Direktori
```
Lab10Web/
├── .htaccess
├── config.php
├── index.php                  # front controller, routing, proteksi route
├── class/
│   ├── Database.php           # + findUserByEmail(), registerUser()
│   ├── Form.php
│   └── Auth.php               # BARU
├── module/
│   ├── artikel/ barang/ kategori/   # dari Praktikum 10
│   ├── auth/                  # BARU
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/             # BARU
│   │   ├── index.php
│   │   └── profil.php
│   └── admin/                 # BARU (pengayaan)
│       └── kelola.php
├── template/
│   ├── header.php
│   ├── sidebar.php            # diperbarui
│   └── footer.php
├── assets/css/style.css
├── latihan/
└── screenshots/
```

## 7. Daftar Route
| Route | Akses | Keterangan |
|---|---|---|
| `/barang/index`, `/artikel/index`, `/kategori/index` | Publik | Daftar data (hanya baca) |
| `/auth/register` | Publik | Form registrasi |
| `/auth/login` | Publik | Form login |
| `/auth/logout` | Login | Logout (hanya POST dengan token CSRF) |
| `/dashboard/index` | Login | Dashboard berisi nama, email, role |
| `/dashboard/profil` | Login | Profil dari data session |
| `/barang/tambah`, `/barang/ubah`, `/barang/hapus` | Login | Mengubah data barang |
| `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` | Login | Mengubah data artikel |
| `/kategori/tambah`, `/kategori/ubah` | Login | Mengubah data kategori |
| `/admin/kelola` | Admin | Daftar pengguna beserta role |

Route yang tidak terdaftar menghasilkan **HTTP 404**. Pengguna yang belum login diarahkan ke `/auth/login`, dan pengguna dengan role yang salah mendapat **HTTP 403**.

## 8. Akun Uji
Akun uji dibuat lewat halaman registrasi dan otomatis berole `user`. Role `admin` tidak dapat dipilih pada form registrasi publik. Akun admin dibuat dengan mengubah role melalui phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Password tidak ditulis pada README ini.

## 9. Langkah Pengujian dan Hasil

### 9.1 Registrasi
Form registrasi (`/auth/register`) berisi nama, email, password, dan konfirmasi password.

![Form registrasi](screenshots/21.png)

**Validasi email.** Email tanpa tanda `@` ditolak oleh browser (atribut `type="email"`). Validasi server dengan `filter_var()` tetap dijalankan sebagai lapis kedua.

![Validasi format email](screenshots/22.png)

**Validasi panjang password.** Password kurang dari 8 karakter ditolak (atribut `minlength` di browser, dan pemeriksaan `strlen()` di server).

![Validasi password minimal 8 karakter](screenshots/23.png)

**Email sudah terdaftar.** Server memeriksa email dengan `findUserByEmail()` sebelum menyimpan. Pesan error tampil di bawah field dan isi form tidak hilang.

![Email sudah terdaftar](screenshots/24.png)

**Registrasi berhasil.** Data disimpan dengan password berupa hash, lalu pengguna diarahkan ke halaman login dengan pesan sukses. Jendela "Save password?" pada gambar berasal dari browser Chrome, bukan dari aplikasi.

![Registrasi berhasil](screenshots/25.png)

### 9.2 Login
**Login gagal.** Kombinasi email dan password yang salah menghasilkan pesan umum "Email atau password tidak sesuai." Pesan sengaja sama untuk email yang tidak terdaftar dan password yang salah, supaya aplikasi tidak membocorkan email mana yang terdaftar.

![Login ditolak](screenshots/26.png)

**Login berhasil.** Session dibuat, ID session diganti dengan `session_regenerate_id(true)`, lalu pengguna diarahkan ke dashboard. Dashboard menampilkan nama, email, dan role dari session. Sidebar kini berisi menu Dashboard, Profil, Tambah Artikel, dan tombol Logout.

![Dashboard setelah login](screenshots/27.png)

### 9.3 Pembatasan Akses
**Akses tanpa login.** Membuka halaman yang dilindungi tanpa login mengarahkan pengguna ke halaman login dengan pesan "Silakan login terlebih dahulu." Pemeriksaan dilakukan oleh router di sisi server.

![Akses tanpa login dialihkan ke login](screenshots/28.png)

### 9.4 Logout
Tombol Logout di sidebar mengirim permintaan POST dengan token CSRF. Data session dan cookie session dihapus, session dihentikan, lalu pengguna kembali ke halaman login dengan pesan "Anda sudah logout."

![Logout berhasil](screenshots/29.png)

### 9.5 Ringkasan Skenario Pengujian
| No | Skenario | Hasil | Bukti |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | `21.png` |
| 2 | Email tidak valid | Ditolak | `22.png` |
| 3 | Password kurang dari 8 karakter | Ditolak | `23.png` |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar." | `24.png` |
| 5 | Registrasi valid | Tersimpan dan diarahkan ke login | `25.png` |
| 6 | Login dengan data salah | Ditolak dengan pesan umum | `26.png` |
| 7 | Login benar | Session dibuat, dashboard terbuka | `27.png` |
| 8 | Akses dashboard tanpa login | Dialihkan ke login | `28.png` |
| 10 | Logout | Session berakhir, kembali ke login | `29.png` |

## 10. Jawaban Pertanyaan Pemahaman
1. **Autentikasi** memastikan identitas pengguna (siapa dia), sedangkan **otorisasi** menentukan apa yang boleh dilakukan pengguna itu.
2. Jika database bocor, password teks biasa langsung terbaca, dan banyak orang memakai password yang sama di layanan lain. Hash satu arah membuat password asli tidak dapat dipulihkan.
3. `password_hash()` membuat hash dari password untuk disimpan, sedangkan `password_verify()` mencocokkan password yang diketik dengan hash tersimpan.
4. `session_start()` memulai atau melanjutkan session dan mengirim cookie session ID. Fungsi ini dipanggil sebelum output karena cookie dikirim lewat header HTTP, dan header tidak dapat dikirim setelah ada output.
5. `session_regenerate_id(true)` mencegah *session fixation*: ID session lama yang mungkin sudah diketahui penyerang diganti ID baru setelah login.
6. Data yang layak disimpan hanya yang diperlukan untuk identitas dan hak akses: id, nama, email, dan role. Password dan hash tidak boleh disimpan di session.
7. Pemeriksaan di browser dapat dilewati dengan mengetik URL langsung. Hanya pemeriksaan di server yang dapat dipercaya.
8. Menyembunyikan menu hanya mengatur tampilan, sedangkan route tetap dapat dibuka lewat URL. Membatasi akses route berarti server menolak permintaan pengguna yang tidak berhak.
9. Jika role dapat dipilih bebas, siapa pun dapat mendaftar sebagai admin dan mendapat akses penuh. Role harus ditentukan oleh sistem atau administrator.
10. Alur login: pengguna mengirim email dan password, server mencari akun berdasarkan email, `password_verify()` memeriksa password, ID session diganti, data pengguna disimpan di `$_SESSION["user"]`, lalu pengguna diarahkan ke dashboard. Pada request berikutnya, router memanggil `Auth::requireLogin()` dan dashboard tampil karena session masih ada.

## 11. Kendala dan Solusi
Ganti atau tambahkan sesuai pengalaman sendiri.

| Kendala | Penyebab | Solusi |
|---|---|---|
| Login gagal dengan akun dari Praktikum 10 (`26.png`) | Akun lama dibuat sebelum kolom `password_hash` ada, sehingga hash-nya kosong | Membuat akun baru lewat halaman registrasi. Password lama tidak dimasukkan sebagai teks biasa |
| Registrasi ditolak dengan pesan "Email sudah terdaftar." (`24.png`) | Kolom `email` bersifat `UNIQUE` dan email tersebut sudah dipakai | Memakai email lain atau login dengan akun yang sudah ada |
| Data lama pada tabel `users` menghalangi penambahan kolom `NOT NULL` | Tabel sudah berisi baris sehingga kolom baru tidak punya nilai awal | Menambahkan `DEFAULT ''` pada `password_hash` sebagai migrasi bertahap |

## 12. Catatan Keamanan
- Password disimpan sebagai hash (`password_hash`) dan diperiksa dengan `password_verify`.
- Semua query yang menerima input memakai prepared statement.
- ID session diganti setelah login, dan data session tidak memuat password atau hash.
- Pesan login gagal bersifat umum agar tidak membocorkan email yang terdaftar.
- Setiap route yang dilindungi diperiksa di sisi server oleh router; menyembunyikan menu hanya mengatur tampilan.
- Role admin tidak dapat dipilih saat registrasi; `registerUser()` selalu menyimpan role `user`.
- Form login, registrasi, dan logout memakai token CSRF, dan seluruh keluaran HTML di-escape dengan `htmlspecialchars()`.
