# Lab10Web - Praktikum 12: Integrasi API dan Web Dinamis

| | |
|---|---|
| **Nama** | Riksa Siddiq Alrizki |
| **NIM** | 312510015 |
| **Kelas** | I253A |
| **Program Studi** | Teknik Informatika |
| **Mata Kuliah** | Pemrograman Web |
| **Branch** | `praktikum-12` |
| **Topik** | REST API, JSON, HTTP method, dan Fetch/AJAX |

## 1. Deskripsi Project
Praktikum 12 melanjutkan project Lab10Web dari Praktikum 10 (class library, routing, modul) dan Praktikum 11 (login dan session). Ditambahkan:

- **REST API artikel** (`api/artikel.php`) yang mengirim dan menerima JSON dengan status HTTP yang sesuai.
- **JavaScript Fetch** (`assets/js/artikel-api.js`) untuk mengambil dan mengirim data tanpa memuat ulang halaman.
- **Halaman demo** (`/artikel/api-demo`) yang menampilkan keadaan loading, data kosong, error, serta form tambah artikel.
- **Pengamanan API**: login dan token CSRF untuk operasi yang mengubah data, validasi di server, prepared statement, dan pesan error umum.

CRUD, login, dan routing dari Praktikum 10 dan 11 tetap berjalan tanpa perubahan fungsi.

## 2. Perubahan pada Base Project
| File | Perubahan |
|---|---|
| `api/artikel.php` | **Baru.** Endpoint REST: GET, POST, PUT, PATCH, DELETE |
| `assets/js/artikel-api.js` | **Baru.** Fetch untuk GET, POST, dan DELETE |
| `module/artikel/api-demo.php` | **Baru.** Halaman pemanggil API |
| `class/Database.php` | Ditambah `getAllArticles()` dan `getLastId()` |
| `index.php` | Route `artikel/api-demo` didaftarkan pada whitelist |
| `template/sidebar.php` | Menu "Demo API Artikel" |
| `assets/css/style.css` | Gaya untuk daftar artikel dan pesan API |

## 3. Kebutuhan Perangkat dan Cara Menjalankan
- XAMPP (Apache dan MySQL/MariaDB), PHP 8.1 atau lebih baru dengan ekstensi `mysqli`
- Google Chrome (DevTools untuk Network dan Console), Visual Studio Code, Git dan GitHub

Langkah menjalankan:
1. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`, lalu Start **Apache** dan **MySQL**.
2. Pastikan database `latihan_oop` dan tabel `users`, `kategori`, `artikel` sudah ada (lihat README Praktikum 10 dan 11).
3. Buka halaman demo: `http://localhost/Lab10Web/artikel/api-demo`.
4. Buka endpoint langsung: `http://localhost/Lab10Web/api/artikel.php`.
5. Untuk menambah atau menghapus data, login dulu lewat `http://localhost/Lab10Web/auth/login`, lalu muat ulang halaman demo.

## 4. Struktur Direktori
```
Lab10Web/
├── api/
│   └── artikel.php             # BARU: endpoint REST (JSON)
├── assets/
│   ├── css/style.css
│   └── js/
│       └── artikel-api.js      # BARU: Fetch
├── class/
│   ├── Database.php            # + getAllArticles(), getLastId()
│   ├── Form.php
│   └── Auth.php
├── module/
│   ├── artikel/
│   │   ├── api-demo.php        # BARU: halaman pemanggil API
│   │   └── ...                 # dari Praktikum 10
│   ├── auth/  dashboard/  barang/  kategori/
├── template/
├── config.php
├── index.php
└── .htaccess
```

## 5. Dokumentasi API

### 5.1 Endpoint dan Method
Alamat dasar: `http://localhost/Lab10Web/api/artikel.php`

| Method | URL | Login | Fungsi | Status sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Tidak | Daftar artikel | 200 |
| GET | `/api/artikel.php?id=N` | Tidak | Satu artikel | 200 |
| POST | `/api/artikel.php` | Ya | Tambah artikel | 201 |
| PUT | `/api/artikel.php?id=N` | Ya | Ganti seluruh artikel | 200 |
| PATCH | `/api/artikel.php?id=N` | Ya | Ubah sebagian artikel | 200 |
| DELETE | `/api/artikel.php?id=N` | Ya | Hapus artikel | 200 |

### 5.2 Format Request
POST dan PUT memakai header `Content-Type: application/json` dan `X-CSRF-Token`:

```json
{"judul":"Belajar Rest Api","isi":"ini artikel dari fetch","kategori_id":2,"status":"terbit","tag":["PHP","MySQL"]}
```

`judul`, `isi`, dan `kategori_id` wajib diisi. `status` bernilai `draft` atau `terbit` (bawaan `draft`). `tag` bersifat opsional.

### 5.3 Format Response
Sukses:
```json
{"success":true,"message":"Artikel berhasil ditambahkan","id":5}
```
Gagal (validasi):
```json
{"success":false,"message":"Judul wajib diisi (maksimal 150 karakter).","errors":{"judul":"...","kategori_id":"...","isi":"..."}}
```
Semua response berupa JSON dengan `Content-Type: application/json; charset=utf-8`.

### 5.4 Autentikasi dan Keamanan
- Method selain GET memerlukan login (cookie session dari Praktikum 11). Tanpa login, server menjawab **401 dalam bentuk JSON**, bukan pengalihan ke halaman HTML.
- Selain login, operasi tulis memerlukan header `X-CSRF-Token`. Token tersedia di halaman `/artikel/api-demo` dan dikirim otomatis oleh JavaScript.
- Semua input divalidasi di server dan semua query memakai prepared statement.
- Detail error database tidak dikirim ke client; hanya pesan umum.

### 5.5 Status HTTP
| Status | Arti |
|---|---|
| 200 | OK |
| 201 | Created (artikel berhasil dibuat) |
| 400 | Data atau ID tidak valid |
| 401 | Belum login |
| 403 | Token CSRF tidak valid |
| 404 | Artikel tidak ditemukan |
| 405 | Method tidak didukung |
| 500 | Kesalahan server (pesan umum) |

## 6. Hasil Pengujian

### 6.1 GET: mengambil data
Request `GET /api/artikel.php` menghasilkan status **200 OK** dengan `Content-Type: application/json; charset=utf-8`, serta header `X-Content-Type-Options: nosniff` dan `Cache-Control: no-store`. Pada gambar, pengguna belum login sehingga halaman hanya dapat membaca data.

![GET endpoint artikel](screenshots/30.png)

### 6.2 POST tanpa login (401)
Form diisi dan dikirim saat belum login. Server menjawab **401 Unauthorized** dalam bentuk JSON, tidak mengalihkan ke halaman login.

![POST tanpa login, status 401](screenshots/31.png)

Tab Payload menampilkan data yang dikirim browser (`judul`, `kategori_id`, `status`, `isi`) dalam bentuk JSON.

![Payload request tanpa login](screenshots/32.png)

### 6.3 POST valid setelah login (201)
Setelah login (status pada halaman: "login sebagai Riksa Siddiq Alrizki"), data dikirim dengan Fetch. Server menjawab **201 Created**, dan daftar artikel diperbarui tanpa memuat ulang halaman.

![POST valid, status 201](screenshots/33.png)

Payload request:

![Payload POST valid](screenshots/34.png)

Response server berisi `success: true`, pesan sukses, dan `id` artikel baru:

![Response POST valid](screenshots/35.png)

### 6.4 Validasi server: data kosong (400)
Form tidak dapat dipakai untuk menguji data kosong karena atribut `required` menahannya di browser. Karena itu data kosong dikirim langsung lewat Console untuk membuktikan bahwa **server** menolaknya. Console menampilkan status 400 beserta pesan validasi. Pada halaman juga terlihat data berisi karakter HTML tampil sebagai teks.

![Console: POST data kosong, status 400](screenshots/36.png)

Payload yang dikirim (semua kosong):

![Payload data kosong](screenshots/37.png)

Response server berisi pesan untuk setiap field yang tidak valid:

![Response validasi 400](screenshots/38.png)

### 6.5 Method tidak didukung (405)
Request dengan method `OPTIONS` ditolak dengan status **405 Method Not Allowed** dan pesan "Method tidak diizinkan".

![Console: OPTIONS, status 405](screenshots/39.png)

Header response `Allow` menyebutkan method yang didukung (GET, POST, PUT, PATCH, DELETE):

![Header Allow pada status 405](screenshots/40.png)

### 6.6 Data berisi karakter HTML
Artikel dengan judul `<b>Tebal</b>` dan isi `<script>alert('x')</script>` disimpan apa adanya, dan JSON-nya terlihat pada tab Preview. Di halaman, keduanya tampil sebagai **teks biasa** dan tidak ada popup, karena JavaScript memasang data dengan `textContent`, bukan `innerHTML`.

![Karakter HTML tampil sebagai teks](screenshots/46.png)

### 6.7 Fetch gagal karena jaringan
Mode jaringan DevTools diubah menjadi **Offline**, lalu form dikirim. Request gagal (ditandai merah di Network tab) dan tidak menghasilkan status HTTP. JavaScript menangkap kegagalan itu dengan `try ... catch` dan menampilkan pesan gagal di halaman.

![Request gagal pada mode Offline](screenshots/41.png)

### 6.8 Data kosong dan DELETE (pengayaan)
Artikel dihapus dengan tombol Hapus yang memakai method **DELETE** (`api/artikel.php?id=7`). Server menjawab **200 OK**, halaman menampilkan pesan "Artikel berhasil dihapus", dan setelah artikel terakhir terhapus muncul tampilan data kosong "Belum ada artikel."

![DELETE berhasil, status 200](screenshots/43.png)

Halaman Daftar Artikel biasa (Praktikum 10) juga menampilkan keadaan kosong yang sama:

![Daftar artikel kosong](screenshots/42.png)

### 6.9 Database tidak tersedia (500)
MySQL dihentikan, lalu form dikirim. Server menjawab **500 Internal Server Error** dengan pesan umum, dan halaman menampilkan "Gagal: Terjadi kesalahan pada server".

![POST saat database mati, status 500](screenshots/45.png)

Membuka endpoint langsung pada keadaan yang sama menampilkan JSON error umum tanpa detail teknis:

![JSON error 500 pada endpoint](screenshots/44.png)

### 6.10 Ringkasan Skenario
| No | Skenario | Hasil yang diharapkan | Bukti |
|---|---|---|---|
| 1 | GET endpoint artikel | Status 200 dan JSON | `30.png`, `46.png` |
| 2 | GET saat tabel kosong | Tampilan data kosong | `43.png`, `42.png` |
| 3 | POST tanpa judul dan isi | Status 400 dan pesan validasi | `36.png`, `37.png`, `38.png` |
| 4 | POST tanpa login | Status 401 dan JSON | `31.png`, `32.png` |
| 5 | POST valid setelah login | Status 201 dan data tersimpan | `33.png`, `34.png`, `35.png` |
| 6 | Method tidak didukung | Status 405 | `39.png`, `40.png` |
| 7 | Database tidak tersedia | Status 500 dengan pesan umum | `45.png`, `44.png` |
| 8 | Fetch gagal jaringan | Pesan error terlihat | `41.png` |
| 9 | Data berisi karakter HTML | Tampil sebagai teks | `46.png` |
| Pengayaan | DELETE | Status 200 | `43.png` |

## 7. Jawaban Pertanyaan Pemahaman
1. **API** adalah antarmuka komunikasi antarperangkat lunak. **REST API** adalah gaya perancangan API yang berbasis resource dan memanfaatkan method HTTP.
2. **Endpoint** adalah alamat resource yang menerima request, misalnya `GET /api/artikel.php`.
3. **GET** membaca data, **POST** membuat data baru, **PUT** mengganti seluruh resource, **PATCH** mengubah sebagian resource, dan **DELETE** menghapus data.
4. JSON berupa teks yang ringkas, mudah dibaca manusia, tidak bergantung pada bahasa pemrograman, dan langsung dapat diolah JavaScript.
5. Body JSON bersifat terstruktur (mendukung objek bersarang dan array) dan dikirim dengan `Content-Type: application/json`, sedangkan form-urlencoded berupa pasangan `kunci=nilai` yang datar dan dibaca lewat `$_POST`.
6. Fetch tidak melempar error untuk status 4xx atau 5xx. `response.ok` diperiksa agar respons gagal tidak diproses seolah berhasil.
7. `JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim, sedangkan `response.json()` membaca body respons dan mengubahnya menjadi objek JavaScript.
8. Validasi di browser dapat dilewati (misalnya lewat Console, seperti pada pengujian skenario 3), sehingga hanya validasi di server yang dapat dipercaya.
9. Browser otomatis menyertakan cookie session pada setiap request, sehingga situs lain dapat memicu request atas nama pengguna yang sedang login (CSRF). Karena itu diperlukan token tambahan seperti header `X-CSRF-Token`.
10. **401**: belum login. **403**: tidak berhak atau token salah. **404**: resource tidak ditemukan. **500**: kesalahan di sisi server.

## 8. Kendala dan Langkah Debugging
| Kendala | Penyebab | Solusi |
|---|---|---|
| Data kosong tidak dapat dikirim lewat form untuk menguji status 400 | Atribut `required` menahan pengiriman di browser | Mengirim request langsung dari Console dengan `fetch()` |
| Chrome menolak menempelkan kode di Console | Perlindungan bawaan Chrome terhadap kode yang ditempel | Mengetik `allow pasting` lalu menekan Enter |
| Properti `$conn` pada class `Database` tidak dapat diakses endpoint | Properti dibuat `protected` pada Praktikum 10 | Menambah method publik `getAllArticles()` dan `getLastId()` sehingga enkapsulasi tetap terjaga |
| Pengujian status 500 memerlukan database mati | Kesalahan server hanya muncul jika koneksi gagal | Menghentikan MySQL di XAMPP sementara, lalu menyalakannya lagi setelah pengujian |

## 9. Catatan Keamanan
- Operasi yang mengubah data wajib login dan memakai token CSRF.
- Seluruh input divalidasi di server dan semua query memakai prepared statement.
- Pesan error ke client bersifat umum; detail error hanya masuk ke log server.
- Data dari server ditampilkan dengan `textContent` sehingga karakter HTML tidak dieksekusi.
- Response API tidak memuat `password_hash` atau data sensitif lain.
