<?php

    class Produk{
        public $nama, $harga, $stok;

        public function __construct($nama, $harga, $stok)
        {
            $this->nama = $nama;
            $this->harga = $harga;
            $this->stok = $stok;
        }

        public function tampilkanDetail(){
            echo "Nama Produk :  " . $this->nama . "<br>";
            echo "Harga :  Rp" . number_format( $this->harga, 0, ',','.' ) . "<br>";
            echo "Stok : " . $this->stok . "<br>";
        }

        public function terapkanDiskon($persentase){
            $diskon = $this->harga * ($persentase / 100);
            return $this->harga -= $diskon;
        }

        public function cekKetersedian(){
            return $this->stok > 0 ? "Tersedia" : "Stok Habis";
        }

        public function getHarga(){
            return $this->harga;
        }

        public function getStok(){
            return $this->stok;
        }
    }

    class Toko{

        private $dataProduk = [];

        public function tambahProduk($namaProduk){
            $this->dataProduk[] = $namaProduk;
            echo "DATA PRODUK BERHASIL DITAMBAHKAN <br>";
        }

        public function hitungTotalInventaris(){
            $totalNilai = 0;
            foreach ($this->dataProduk as $item){
                $totalNilai += ($item->getHarga() * $item->getStok());
            }
            return "Total Nilai Inventaris : Rp" . number_format($totalNilai, 0, ',','.');
        }
    }

    $tokoElektronikNuzul = new Toko();

    $laptop = new Produk("Lenovo Ideapad Slim 3", 8000000, 5);
    $hp = new Produk("Redmi 12", 1800000, 10);
    $pc = new Produk("Lenovo ThinkCentre", 5000000, 15);

    echo "<b>[1] -> Menambahkan Produk ke Toko Elektronik Nuzul</b><br>";
    $tokoElektronikNuzul->tambahProduk($laptop);
    $tokoElektronikNuzul->tambahProduk($hp);
    $tokoElektronikNuzul->tambahProduk($pc);
    echo "<hr>";

    echo "<b>[2] -> Cek Detail dan Ketersediaan Barang: </b><br>";
    echo "- " . $laptop->tampilkanDetail() . "| Status : <b>" . $laptop->cekKetersedian() . "</b><br><br>";
    echo "- " . $hp->tampilkanDetail() . "| Status : <b>" . $hp->cekKetersedian() . "</b><br><br>";
    echo "- " . $pc->tampilkanDetail() . "| Status : <b>" . $pc->cekKetersedian() . "</b><br><br>";
    echo "<hr>";

    echo "<b>[3] -> Atur diskon untuk salah satu produk : </b><br>";
    $laptop->terapkanDiskon(10);
    echo "Harga laptop terkena diskon 10% adalah : Rp" . number_format($laptop->getHarga(), 0, ',','.');
    echo "<hr>";

    echo "<b>[4] -> Laporan Inventaris:</b><br>";
    echo $tokoElektronikNuzul->hitungTotalInventaris() . "<br>";

?>