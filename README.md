
# Praktikum 13: Testing, Debugging, Performa, Usability, dan Pagination AJAX

**Nama:** Riksa Siddiq Alrizki | **NIM:** 312510015 | **Kelas:** I253A | Universitas Pelita Bangsa

Lanjutan dari Praktikum 12. Aplikasi PHP modular diuji, diperbaiki, diaudit performanya, dan ditambah pencarian serta pagination AJAX pada daftar artikel. Lingkungan uji: Windows, XAMPP (Apache 2.4.58, PHP 8.2.12), Google Chrome, localhost.

## Perubahan
- `api/artikel-list.php`: data artikel 10 per halaman, dengan pencarian; tamu hanya melihat artikel terbit.
- `assets/js/artikel-list.js`: pengambilan data dengan fetch, pagination, dan pesan kosong/gagal.
- `module/artikel/index.php`: tampilan daftar berbasis AJAX.
- `api/artikel.php`: draft disembunyikan dari tamu.
- `class/auth.php` menjadi `class/Auth.php`, dan karakter `<` berlebih di `template/sidebar.php` dihapus.

## Cara menjalankan
Letakkan project di `C:\xampp\htdocs\Lab10Web`, start Apache dan MySQL, lalu buka `http://localhost/Lab10Web/`.

## 1. Test case
TC-01 sampai TC-10 berstatus PASS. Draft yang diakses tamu (TC-11) awalnya FAIL dan PASS setelah diperbaiki. `?id=abc` belum memiliki bukti uji.

**TC-01 – login-valid**

![TC-01_login-valid](screenshot13/TC-01_login-valid.png)

**TC-02 – password-salah**

![TC-02_password-salah](screenshot13/TC-02_password-salah.png)

**TC-03 – akses-tanpa-sesi**

![TC-03_akses-tanpa-sesi](screenshot13/TC-03_akses-tanpa-sesi.png)

**TC-04a – logout**

![TC-04a_logout](screenshot13/TC-04a_logout.png)

**TC-04b – akses-setelah-logout**

![TC-04b_akses-setelah-logout](screenshot13/TC-04b_akses-setelah-logout.png)

**TC-05 – validasi-judul**

![TC-05_validasi-judul](screenshot13/TC-05_validasi-judul.png)

**TC-06 – tambah-artikel**

![TC-06_tambah-artikel](screenshot13/TC-06_tambah-artikel.png)

**TC-07 – ubah-artikel**

![TC-07_ubah-artikel](screenshot13/TC-07_ubah-artikel.png)

**TC-08 – hapus-artikel**

![TC-08_hapus-artikel](screenshot13/TC-08_hapus-artikel.png)

**TC-09 – api-valid**

![TC-09_api-valid](screenshot13/TC-09_api-valid.png)

**TC-10 – api-id-tidak-ada**

![TC-10_api-id-tidak-ada](screenshot13/TC-10_api-id-tidak-ada.png)

## 2. Pengujian pagination
AJ-01 sampai AJ-08 berstatus PASS. Karakter `%` dianggap teks biasa, dan `page=99` menghasilkan data kosong.

**AJ-01 – halaman-pertama**

![AJ-01_halaman-pertama](screenshot13/AJ-01_halaman-pertama.png)

**AJ-02 – berikutnya**

![AJ-02_berikutnya](screenshot13/AJ-02_berikutnya.png)

**AJ-03 – sebelumnya**

![AJ-03_sebelumnya](screenshot13/AJ-03_sebelumnya.png)

**AJ-04 – pencarian-cocok**

![AJ-04_pencarian-cocok](screenshot13/AJ-04_pencarian-cocok.png)

**AJ-05 – tidak-ditemukan**

![AJ-05_tidak-ditemukan](screenshot13/AJ-05_tidak-ditemukan.png)

**AJ-06 – cari-dari-halaman-akhir**

![AJ-06_cari-dari-halaman-akhir](screenshot13/AJ-06_cari-dari-halaman-akhir.png)

**AJ-07 – input-kosong**

![AJ-07_input-kosong](screenshot13/AJ-07_input-kosong.png)

**AJ-08 – request-gagal**

![AJ-08_request-gagal](screenshot13/AJ-08_request-gagal.png)

**AJ-khusus – karakter-persen**

![AJ-khusus_karakter-persen](screenshot13/AJ-khusus_karakter-persen.png)

**AJ-khusus – page99-draft-terhitung**

![AJ-khusus_page99-draft-terhitung](screenshot13/AJ-khusus_page99-draft-terhitung.png)

**AJ-khusus – page99-sesudah**

![AJ-khusus_page99-sesudah](screenshot13/AJ-khusus_page99-sesudah.png)

## 3. Debugging
| Temuan | Perbaikan |
|---|---|
| Draft terbaca tamu lewat API | Tamu hanya menerima status terbit |
| Draft terhitung pada daftar AJAX | Filter status berdasarkan login |
| Risiko `auth.php` di server Linux | Diubah menjadi `Auth.php` |
| Karakter `<` di samping menu | Dihapus dari `sidebar.php` |
| Layout bergeser (CLS 0,111) | Tinggi minimum tabel; CLS menjadi 0,002 |

**C1-sebelum – draft-terbuka**

![C1-sebelum_draft-terbuka](screenshot13/C1-sebelum_draft-terbuka.png)

**C1-sesudah – daftar-tamu**

![C1-sesudah_daftar-tamu](screenshot13/C1-sesudah_daftar-tamu.png)

**C1-sesudah – draft-404**

![C1-sesudah_draft-404](screenshot13/C1-sesudah_draft-404.png)

**C1-sesudah – draft-saat-login**

![C1-sesudah_draft-saat-login](screenshot13/C1-sesudah_draft-saat-login.png)

**C2 – rename-Auth**

![C2_rename-Auth](screenshot13/C2_rename-Auth.png)

**C3-sebelum – karakter-nyasar**

![C3-sebelum_karakter-nyasar](screenshot13/C3-sebelum_karakter-nyasar.png)

**C3-sesudah – dashboard**

![C3-sesudah_dashboard](screenshot13/C3-sesudah_dashboard.png)

**C – console-api-demo**

![C_console-api-demo](screenshot13/C_console-api-demo.png)

**C – log-apache**

![C_log-apache](screenshot13/C_log-apache.png)

## 4. Audit performa (`/artikel/index`, 32 data)
| Indikator | Sebelum | Sesudah pagination |
|---|---|---|
| Request | 4 | 6 |
| Transferred | 61,6 kB | 41,2 kB |
| Dokumen index | 27,2 kB | 2,5 kB |
| Load | 180 ms | 120 ms |

Data Network diukur sebelum perbaikan CLS. Skor Lighthouse akhir 100 (skor sebelum pagination tidak dicatat). Halaman `/auth/login`: 4 request, 36,3 kB, skor 100.

**D-cls-sebelum – metrik**

![D-cls-sebelum_metrik](screenshot13/D-cls-sebelum_metrik.png)

**D-cls-sebelum – skor**

![D-cls-sebelum_skor](screenshot13/D-cls-sebelum_skor.png)

**D-login – lighthouse**

![D-login_lighthouse](screenshot13/D-login_lighthouse.png)

**D-login – network**

![D-login_network](screenshot13/D-login_network.png)

**D-sebelum – metrik**

![D-sebelum_metrik](screenshot13/D-sebelum_metrik.png)

**D-sebelum – network**

![D-sebelum_network](screenshot13/D-sebelum_network.png)

**D-sesudah – metrik**

![D-sesudah_metrik](screenshot13/D-sesudah_metrik.png)

**D-sesudah – network**

![D-sesudah_network](screenshot13/D-sesudah_network.png)

**D-sesudah – skor**

![D-sesudah_skor](screenshot13/D-sesudah_skor.png)

## 5. Usability
| Responden | U-01 s.d. U-05 | Waktu | Rata-rata kuesioner |
|---|---|---|---|
| R1 | Berhasil | 4 menit | 4,17 |
| R2 | Berhasil | 6 menit | 4,00 |
| R3 | Berhasil | 8 menit | 4,50 |

Rata-rata keseluruhan 4,22 dari 5. Nilai terendah pada kenyamanan (3,33) dan pengisian form (3,67). Tiga responden tidak mewakili seluruh pengguna.

## Kesimpulan
Temuan utama sudah diperbaiki dan pagination mengurangi ukuran data yang ditransfer. Rekomendasi: perjelas umpan balik form, rapikan posisi tombol Login, dan perkecil favicon.
