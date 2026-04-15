<?php
    // Class Laptop
    class Laptop{
        
        // Properti
        public $merk;
        public $tipe;
        public $prosesor;
        public $RAM;
        public $storage;
        public $layar;
        public $OS; 

        // Constructor ( sebagai pemanggil data)
        public function __construct($merkLaptop, $tipeLaptop ,$prosesorLaptop, $RAMLaptop, $storageLaptop, $layarLaptop, $OSLaptop)
        {
            $this->merk = $merkLaptop;
            $this->tipe = $tipeLaptop;
            $this->prosesor = $prosesorLaptop;
            $this->RAM = $RAMLaptop;
            $this->storage = $storageLaptop;
            $this->layar = $layarLaptop;
            $this->OS = $OSLaptop;
        }

        // Metode
        public function spesifikasi(){
            echo "
                <b>Merk Laptop</b>
                <table>
                    <tr>
                        <td>Merk</td>
                        <td>:</td>
                        <td><b>{$this->merk}</b></td>
                    </tr>
                    <tr>
                        <td>Tipe</td>
                        <td>:</td>
                        <td><b>{$this->tipe}</b></td>
                    </tr>
                    <tr>
                        <td>Prosesor</td>
                        <td>:</td>
                        <td><b>{$this->prosesor}</b></td>
                    </tr>
                    <tr>
                        <td>RAM</td>
                        <td>:</td>
                        <td><b>{$this->RAM}</b></td>
                    </tr>
                    <tr>
                        <td>Storage</td>
                        <td>:</td>
                        <td><b>{$this->storage}</b></td>
                    </tr>
                    <tr>
                        <td>Resolusi Layar</td>
                        <td>:</td>
                        <td><b>{$this->layar}</b></td>
                    </tr>
                    <tr>
                        <td>Operating System</td>
                        <td>:</td>
                        <td><b>{$this->OS}</b></td>
                    </tr>
                </table><br>
            ";
        }
    }

    // Object
    $cek1 = new Laptop("Asus", "VivoBook_ASUSLaptop X415MA_A416MA", "Intel(R) Celeron(R) N4020 (2) @ 2.80 GHz", "8GB DDR4", "SAMSUNG M.2 NVMe 256GB", "1920x1080 Full HD" ,"Kubuntu 24.04.3 LTS (Noble Numbat) x86_64");
    $cek2 = new Laptop("Lenovo", "Ideapad 330 - 14-IGM", "Intel(R) Celeron(R) N4000 (2) @ 1.20 GHz", "8GB DDR4", "V-GEN PLATINUM SATA-III 256GB", "1366x768 HD" ,"Windows 10 IoT Enterprice LTSC 2021");
    
    // Tampilkan Output
    $cek1->spesifikasi();
    $cek2->spesifikasi();
?>