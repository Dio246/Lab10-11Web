<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><hr>";
    }
}

$mhs1 = new Mahasiswa("312510484", "Dio Surya Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510485", "M. Nashif Hisyam", "Manajemen");
$mhs3 = new Mahasiswa("312510486", "Rizky Ramadhan", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Ubah prodi hanya pada $mhs3 untuk membuktikan independensi object
$mhs3->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Perubahan pada Mahasiswa 3</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>