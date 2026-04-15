<?php

// 1. Membuat Abstract Class (Kerangka Dasar)
abstract class Karyawan {
    protected $nama;
    protected $jabatan;

    public function __construct($nama, $jabatan) {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
    }

    // Method biasa (shared behavior) - Bisa dipakai langsung oleh semua child
    public function getDetailProfil() {
        return "Nama: {$this->nama} | Jabatan: {$this->jabatan}";
    }

    // Abstract method (kontrak) - WAJIB diisi oleh child class
    // Karena cara hitung gaji tiap tipe karyawan berbeda-beda
    abstract public function hitungGaji();
}

// 2. Child Class: Karyawan Tetap
class KaryawanTetap extends Karyawan {
    private $gajiPokok;

    public function __construct($nama, $jabatan, $gajiPokok) {
        // Memanggil constructor dari parent class (Karyawan)
        parent::__construct($nama, $jabatan); 
        $this->gajiPokok = $gajiPokok;
    }

    // Memenuhi kontrak: wajib membuat fungsi hitungGaji()
    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

// 3. Child Class: Freelancer
class Freelancer extends Karyawan {
    private $jamKerja;
    private $tarifPerJam;

    public function __construct($nama, $jabatan, $jamKerja, $tarifPerJam) {
        parent::__construct($nama, $jabatan);
        $this->jamKerja = $jamKerja;
        $this->tarifPerJam = $tarifPerJam;
    }

    // Memenuhi kontrak: wajib membuat fungsi hitungGaji()
    // Perhitungannya berbeda dari Karyawan Tetap
    public function hitungGaji() {
        return $this->jamKerja * $this->tarifPerJam;
    }
}

// ==========================================
// PENGGUNAAN DALAM APLIKASI
// ==========================================

// Membuat objek dari masing-masing child class
$budi = new KaryawanTetap("Budi Santoso", "Manager", 15000000);
$siti = new Freelancer("Siti Aminah", "UI/UX Designer", 40, 150000); // 40 jam, Rp 150.000/jam

// Memasukkan mereka ke dalam satu array yang sama
$daftarKaryawan = [$budi, $siti];

echo "<h3>Laporan Gaji Karyawan</h3>";
echo "<ul>";

// Loop untuk mencetak semua gaji karyawan tanpa perlu mengecek tipe karyawannya (Polymorphism)
foreach ($daftarKaryawan as $karyawan) {
    echo "<li>";
    echo $karyawan->getDetailProfil() . " -> <b>Total Gaji: Rp " . number_format($karyawan->hitungGaji(), 0, ',', '.') . "</b>";
    echo "</li>";
}
echo "</ul>";

?>