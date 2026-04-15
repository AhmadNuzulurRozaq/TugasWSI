<?php

    abstract class Hardware{
        protected $cpu, $ram, $storage, $motherboard;

        public function __construct($cpu, $ram, $storage, $motherboard)
        {
            $this->cpu = $cpu;
            $this->ram = $ram;
            $this->storage = $storage;
            $this->motherboard = $motherboard;
        }

        public function deskripsi(){
            return "
                CPU : {$this->cpu} <br>
                RAM : {$this->ram} GB<br>
                Storage : {$this->storage} GB<br>
                Motherboard : {$this->motherboard} <br>
            ";
        }

        abstract public function info();
    }

    class Laptop extends Hardware{
        
        protected $baterai, $layar, $os, $merk;

        public function __construct($merk, $cpu, $ram, $storage, $motherboard, $baterai, $layar, $os)
        {
            parent::__construct($cpu, $ram, $storage, $motherboard);
            $this->merk = $merk;
            $this->baterai = $baterai;
            $this->layar = $layar;
            $this->os = $os;
        }

        public function info(){
            return "
                Merk : <b>{$this->merk}</b> <br>
                Baterai : {$this->baterai} <br>
                Layar : {$this->layar} <br>
                OS : {$this->os} <br>
            ";
        }
    }

    class Desktop extends Hardware{

        protected $psu, $monitor, $keyboard, $speaker, $mouse, $os, $merk;

        public function __construct($merk,$cpu, $ram, $storage, $motherboard, $psu, $monitor, $keyboard, $speaker, $mouse, $os)
        {
            parent::__construct($cpu, $ram, $storage, $motherboard);
            $this->merk = $merk;
            $this->psu = $psu;
            $this->monitor = $monitor;
            $this->keyboard = $keyboard;
            $this->speaker = $speaker;
            $this->mouse = $mouse;
            $this->os = $os;
        }

        public function info(){
            return "
                Merk : <b>{$this->merk}</b> <br>
                PSU : {$this->psu} <br>
                Monitor : {$this->monitor} <br>
                Keyboard : {$this->keyboard} <br>
                Speaker : {$this->speaker} <br>
                Mouse : {$this->mouse} <br>
                OS : {$this->os} <br>
            ";
        }

    }

    $laptop1 = new Laptop("Lenovo Ideapad 330", "Intel(R) Celeron N4000", 8, 256, "MX-001", 44, "1366x768 HD", "Debian 13 Trixie");
    $laptop2 = new Laptop("Asus Vivobook A416MA", "Intel(R) Celeron N4020", 8, 256, "AS-001", 44, "1920x1080 FHD", "Windows 10 IoT Enterprice LTSC 2021");
    $pc1 = new Desktop("Lenovo ThinkCentre T230", "Intel Core(R) I7-102204", 16, 512, "MXR-001", "Athlon 1000 Watt", "2560x1440 QHD", "Robot RK-20", "Advance AS-01", "Robot M-20", "Linux Ubuntu 24.04 LTS");

    $device = [$laptop1, $laptop2, $pc1];

    echo "<h3>DAFTAR LAPTOP DAN PC</h3>";
    echo "<ul>";

    foreach ($device as $device){
        echo "<hr>";
        echo "<li>";
        echo $device->info() . $device->deskripsi() . "<br>";
        echo "</li>";
    }
    echo "</ul>";
?>
