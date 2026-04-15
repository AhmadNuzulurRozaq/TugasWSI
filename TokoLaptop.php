<?php

    class TokoLaptop{
        
        protected $nama, $harga, $stock;

        public function __construct($namaLaptop, $hargaLaptop, $stockLaptop)
        {
            $this->nama = $namaLaptop;
            $this->harga = $hargaLaptop;
            $this->stock = $stockLaptop;
        }

        public function getInfo(){
            return "
                Nama Laptop : {$this->nama} <br>
                Harga Laptop : {$this->harga} <br>
                Stock Laptop : {$this->stock} <br>
            ";
        }
    }

    class Laptop extends TokoLaptop{

        protected $tipe;

        public function __construct($namaLaptop, $hargaLaptop, $stockLaptop, $tipeLaptop)
        {
            parent::__construct($namaLaptop, $hargaLaptop, $stockLaptop);
            $this->tipe = $tipeLaptop;
        }

        public function tipeLaptop(){
            return "
                Tipe Laptop : {$this->tipe} <br>
            ";
        }
    }

    class Spesifikasi extends Laptop{

        protected $processor, $ram, $storage;

        public function __construct($namaLaptop, $hargaLaptop, $stockLaptop, $tipeLaptop, $processorLaptop, $ramLaptop, $storageLaptop)
        {
            parent::__construct($namaLaptop, $hargaLaptop, $stockLaptop, $tipeLaptop);
            $this->processor = $processorLaptop;
            $this->ram = $ramLaptop;
            $this->storage = $storageLaptop;
        }

        public function spesifikasi()
        {
            return "
                Prosesor : {$this->processor} <br>
                RAM : {$this->ram} GB<br>
                Storage : {$this->storage}  GB<br>
            ";
        }

        public function getInfoFull(){
            return parent::getInfo() . $this->tipeLaptop() . $this->spesifikasi();
        }
    }

    $laptop1 = new Spesifikasi("ASUS", 3000000, 10, "Vivobook", "Intel Celeron N4000", 8, 256);
    echo $laptop1->getInfoFull();

?>