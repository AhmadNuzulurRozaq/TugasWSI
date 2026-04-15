<?php

    class Produk{
        var string $sku;
        var string $nama;
        var int $harga;
        var int $stok;

        public function __construct($sku, $nama, $harga, $stok = 0)
        {
            $this->sku = $sku;
            $this->nama = $nama;
            $this->harga = $harga;
            $this->stok = $stok;
        }

        public function tampilkanInfo(){
            echo "-> SKU = " . $this->sku . PHP_EOL . "<br>";
            echo "-> NAMA = " . $this->nama . PHP_EOL . "<br>";
            echo "-> HARGA = " . $this->harga . PHP_EOL. "<br>";
            echo "-> STOK = " . $this->stok . PHP_EOL . "<br>";
        }

        public function beli($qty){
            if ($qty <= 0){
                echo "Stok tidak cukup" . PHP_EOL;
            } elseif ($qty <= $this->stok){
                $this->stok -= $qty;
                echo "Pembelian berhasil, stok berkurang";
            } else {
                echo "Stok Tidak Cukup"; 
            }
        }

        public function restock($qty){
            if ($qty > 0){
                $this->stok += $qty;
                echo "Stok barang berhasil ditambah";
            }
        }
    }

    $barang1 = new Produk("123", "Nuzul", 10000, 20);
    $barang1->tampilkanInfo();

    $barang1->beli(10);
    $barang1->tampilkanInfo();

    $barang1->restock(5);
    $barang1->tampilkanInfo();

?>