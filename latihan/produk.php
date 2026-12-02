<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) {
            echo "Harga tidak boleh negatif.<br>";
            return;
        }
        $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah <= 0) {
            echo "Jumlah tambahan harus lebih dari 0.<br>";
            return;
        }
        $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

$p = new Produk("P001", "Flashdisk 64GB", 85000, 40);
echo "<h3>Data awal</h3>";
$p->tampilkanInfo();

$p->ubahHarga(90000);
$p->tambahStok(10);
echo "<h3>Setelah ubahHarga(90000) dan tambahStok(10)</h3>";
$p->tampilkanInfo();

echo "<h3>Uji nilai tidak valid</h3>";
$p->ubahHarga(-500);
$p->tambahStok(0);

// $p->stok = 999;   //Error: property stok bersifat private