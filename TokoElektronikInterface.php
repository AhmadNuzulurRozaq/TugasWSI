<?php

    interface Diskon{
        public function terapkanDiskon($persentase);
    }

    interface Tampilkan{
        public function tampilkanDetail();
    }

    abstract class ProdukDasar{
        protected $namaBarang, $hargaBarang, $stokBarang;

        public function __construct($namaBarang, $hargaBarang, $stokBarang)
        {
            $this->namaBarang = $namaBarang;
            $this->hargaBarang = $hargaBarang;
            $this->stokBarang = $stokBarang;
        
        }

        public function cekStok(){
            return $this->stokBarang > 0 ? "Tersedia" : "Stok Habis";
        }

        public function getHarga(){
            return $this->hargaBarang;
        }

        public function getStok(){
            return $this->stokBarang;
        }

        public function getNama(){
            return $this->namaBarang;
        }

        abstract public function getKategori();
    }

    class ProdukElektronik extends ProdukDasar implements Diskon, Tampilkan{

        public function getKategori()
        {
            return "Elektronik";
        }

        public function tampilkanDetail(){
            echo "Nama Produk :  " . $this->namaBarang . "<br>";
            echo "Harga :  Rp" . number_format( $this->hargaBarang, 0, ',','.' ) . "<br>";
            echo "Stok : " . $this->stokBarang . "<br>";
        }

        public function terapkanDiskon($persentase)
        {
            $diskon = $this->hargaBarang * ($persentase / 100);
            $this->hargaBarang -= $diskon;
            return $this->hargaBarang;
        }
    }

    class Toko {
        private $dataProduk = [];

        public function tambahProduk($produk) {
            $this->dataProduk[] = $produk;
            echo "Produk <b>{$produk->getNama()}</b> berhasil ditambahkan ke toko. <br>";
        }

        public function hitungTotalInventaris(){
            $total = 0;
            foreach ($this->dataProduk as $item){
                $total += ($item->getHarga() * $item->getStok());
            }
            return "Total Nilai Inventaris : Rp" . number_format($total, 0, ',','.');
        }
    }

    $tokoElektronik = new Toko();

    $laptop = new ProdukElektronik("Lenovo Ideapad Slim 3", 8000000, 5);
    $hp = new ProdukElektronik("Redmi 12", 1800000, 10);
    $pc = new ProdukElektronik("Lenovo ThinkCentre", 5000000, 0); 

    echo "<b>[1] Menambahkan Produk ke Toko</b><br>";
    $tokoElektronik->tambahProduk($laptop);
    $tokoElektronik->tambahProduk($hp);
    $tokoElektronik->tambahProduk($pc);
    echo "<hr>";

    echo "<b>[2] Cek Detail & Ketersediaan Barang</b><br>";
    echo $laptop->tampilkanDetail() . "<br>Status: <b>" . $laptop->cekStok() . "</b><br><br>";
    echo $hp->tampilkanDetail() . "<br>Status: <b>" . $hp->cekStok() . "</b><br><br>";
    echo $pc->tampilkanDetail() . "<br>Status: <b>" . $pc->cekStok() . "</b><br><br>";
    echo "<hr>";

    echo "<b>[3] Menerapkan Diskon</b><br>";
    echo "Harga awal Laptop: Rp8.000.000<br>";
    $laptop->terapkanDiskon(10);
    echo "Harga Laptop setelah diskon 10%: Rp" . number_format($laptop->getHarga(), 0, ',', '.');
    echo "<hr>";

    echo "<b>[4] Menghitung Total Nilai Inventaris</b><br>";
    echo $tokoElektronik->hitungTotalInventaris() . "<br>";

?>