<?php

use SebastianBergmann\CodeCoverage\Report\PHP;

    class Buku{
        public string $kode;
        public string $judul;
        public bool $dipinjam;
        public string $pemegang;

        public function __construct($kode, $judul)
        {
            $this->kode = $kode;
            $this->judul = $judul;
            $this->dipinjam = false;
            $this->pemegang = "";
        }

        public function pinjam($namaPeminjam){
            if ($this->dipinjam == true){
                return "Maaf, Buku telah dipinjam oleh : " . $this->pemegang . "<br>";
            } else{
                $this->dipinjam = true;
                $this->pemegang = $namaPeminjam;
                return "Sukses : Buku berhasil dipinjam oleh : " . $namaPeminjam . "<br>";
            }
        }

        public function kembalikan(){
            if ($this->dipinjam == false){
                return "Buku ini sedang tidak dipinjam <br>";
            } else{
                $this->dipinjam = false;
                $this->pemegang = "";
                return "Sukses : Buku berhasil dikembalikan <br>";
            }
        }

        public function tampilkanStatus(){
            echo "Kode Buku : ". $this->kode . PHP_EOL . "<br>";
            echo "Judul Buku : " . $this->judul . PHP_EOL . "<br>";
            
            if ($this->dipinjam == true){
                echo "Status buku sedang dipinjam oleh : " . $this->pemegang . PHP_EOL . "<br>";
            } else {
                echo "Status : Tersedia". PHP_EOL . "<br>";
            }
        }

    }
    $buku1 = new Buku("B-001", "Buku Fisik Pemrograman PHP");
    $buku1->tampilkanStatus();

    echo "<br>";

    echo $buku1->pinjam("Nuzul");
    $buku1->tampilkanStatus();

    echo "<br>";

    echo $buku1->pinjam("Farel");
    $buku1->tampilkanStatus();

    echo "<br>";

    echo $buku1->kembalikan();
    $buku1->tampilkanStatus();
?>