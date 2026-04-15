<?php
    class PersegiPanjang{
        // Properti (Data)
        public $panjang;
        public $lebar;

        public function __construct($nilaiPanjang, $nilaiLebar)
        {
            $this->panjang = $nilaiPanjang;
            $this->lebar = $nilaiLebar;
        }

        // Rumus Luas
        public function hitungLuas(){
            $luas = $this->panjang * $this->lebar;
            return "Luas = " . $luas . " cm2";
        }

        // Rumus Keliling
        public function hitungKeliling(){
            $keliling = 2 * ($this->panjang + $this->lebar);
            return "Keliling = " . $keliling . " cm2";
        }
    }

    // Membuat Objek
    $InputNilai = new PersegiPanjang(10, 5);

    // Menampilkan output
    echo 
    "
        <h3>Hasil Perhitungan Meja</h3>
        Panjang: {$InputNilai->panjang} | Lebar: {$InputNilai->lebar} <br>
        {$InputNilai->hitungLuas()}
        <br>
        {$InputNilai->hitungKeliling()}
    ";
?>