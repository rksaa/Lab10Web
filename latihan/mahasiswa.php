<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510015", "Riksa Siddiq Alrizki", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510016", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510017", "Sari Lestari", "Teknik Informatika");

echo "<h3>Data awal</h3>";
$mhs1->tampilkanData(); echo "<br>";
$mhs2->tampilkanData(); echo "<br>";
$mhs3->tampilkanData();

// Mengubah satu object tidak memengaruhi object lain
$mhs2->ubahProgramStudi("Teknik Komputer");

echo "<h3>Setelah mhs2 pindah program studi</h3>";
$mhs1->tampilkanData(); echo "<br>";
$mhs2->tampilkanData(); echo "<br>";
$mhs3->tampilkanData();