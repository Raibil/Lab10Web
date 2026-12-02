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
 
    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
 
    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}
 
$m1 = new Mahasiswa("2024001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("2024002", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra Dewi", "Teknik Informatika");
 
echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
 
// Ubah program studi hanya pada object $m1
$m1->ubahProgramStudi("Sains Data");
 
echo "<h3>Setelah \$m1 diubah (m2 dan m3 tetap)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
?>
