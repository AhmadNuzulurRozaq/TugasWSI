<?php

    interface OperasionalProduk{
        public function terapkanDiskon(float $persentase);
        public function cekKetersediaan();
    }

    abstract class ProdukElektronik implements OperasionalProduk{
        protected $nama, $harga, $stok;

        public function __construct(string $nama, float $harga, int $stok)
        {
            if ($stok < 0){
                throw new Exception("Stok tidak boleh negatif");
            }
            if ($harga < 0){
                throw new Exception("Harga tidak boleh negatif");
            }
            $this->nama = $nama;
            $this->harga = $harga;
            $this->stok = $stok;
        }

        abstract public function tampilkanDetail();

        public function terapkanDiskon(float $persentase){
            if ($persentase < 0 || $persentase > 100){
                throw new Exception("Persentase diskon tidak valid");
            }
            $potongan = ($this->harga * $persentase) / 100;
            $this->harga -= $potongan;
            echo "Diskon {$persentase}% berhasil diterapkan pada produk {$this->nama} <br>";
        }

        public function cekKetersediaan()
        {
            return $this->stok > 0 ? "Tersedia {$this->stok} unit" : "Stok habis";
        }

        public function getNama(){
            return $this->nama;
        }

        public function getHarga(){
            return $this->harga;
        }

        public function getStok(){
            return $this->stok;
        }
    }

    class TV extends ProdukElektronik{

        protected $ukuranLayar;

        public function __construct (string $nama, float $harga, int $stok, float $ukuranLayar){
            parent::__construct($nama, $harga, $stok);
            $this->ukuranLayar = $ukuranLayar;
        }

        public function tampilkanDetail()
        {
            $hargaFormat = number_format($this->harga, 0, ',', '.');
            echo "Nama Produk : {$this->nama} <br>";
            echo "Harga Produk : Rp {$hargaFormat} <br>";
            echo "Ukuran Layar : {$this->ukuranLayar} inch <br>";
            echo "Status : {$this->cekKetersediaan()} <br>";
            echo "Stok : {$this->stok} unit <br>";
        }
    }

    class HP extends ProdukElektronik{
        protected $os, $ram, $storage;

        public function __construct(string $nama, float $harga, int $stok, string $os, int $ram, int $storage)
        {
            parent::__construct($nama, $harga, $stok);
            $this->os = $os;
            $this->ram = $ram;
            $this->storage = $storage;
        }

        public function tampilkanDetail(){
            $hargaFormat = number_format($this->harga, 0, ',','.');
            echo "Nama Produk : {$this->nama} <br>";
            echo "Harga Produk : Rp {$hargaFormat} <br>";
            echo "OS : {$this->os} <br>";
            echo "RAM : {$this->ram} GB <br>";
            echo "Storage : {$this->storage} GB <br>";
            echo "Status : {$this->cekKetersediaan()} <br>";
            echo "Stok : {$this->stok} unit <br>";
        }

    }

    class TokoElektronik{
        private $dataProduk = [];

        public function tambahProduk(ProdukElektronik $produk){
            $this->dataProduk[] = $produk;
            echo "Produk {$produk->getNama()} berhasil ditambahkan ke toko. <br>";
        }

        public function tampilkanKatalog(){
            echo "<br>";
            echo "=== KATALOG PRODUK === <br>";
            foreach ($this->dataProduk as $produk){
                $produk->tampilkanDetail();
                echo "========================<br>";
            }
        }

        public function hitungTotalInventaris(){
            $total = 0;
            foreach ($this->dataProduk as $produk){
                $total += ($produk->getHarga() * $produk->getStok());
            }
            return "Total Nilai Inventaris : Rp" . number_format($total, 0, ',', '.');
        }
    }

    try{

        $tokoElektronik = new TokoElektronik();

        $tv = new TV("Xiaomi TV A 32", 1800000, 20, 32);
        $hp = new HP("Redmi 12", 1800000, 20, "Android 12", 8, 128);

        $tokoElektronik->tambahProduk($tv);
        $tokoElektronik->tambahProduk($hp);

        $tokoElektronik->tampilkanKatalog();

        $tv->terapkanDiskon(10);
        $hp->terapkanDiskon(10);

        $tokoElektronik->tampilkanKatalog();

        echo "<br>";
        echo $tokoElektronik->hitungTotalInventaris();

    } 
    catch(Exception $e) {
        echo "Pesan Error : <br>";
        echo $e->getMessage();
    }

?>