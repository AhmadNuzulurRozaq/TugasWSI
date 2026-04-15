<?php
class LinuxDistro {
    // 1. Property (Data)
    public $namaDistro;
    public $basis;
    public $desktopEnv;

    // 2. Constructor
    public function __construct($nama, $basis, $de) {
        // 3. Penggunaan $this
        $this->namaDistro = $nama;
        $this->basis = $basis;
        $this->desktopEnv = $de;
    }

    // 4. Method (Perilaku/Fungsi)
    public function infoInstall() {
        return "Sedang menginstall <b>" . $this->namaDistro . "</b> " .
               "(Basis: " . $this->basis . ") dengan tampilan " . $this->desktopEnv . ".";
    }
}

// 5. Object (Instansiasi)
$osLinux = new LinuxDistro("Kubuntu", "Ubuntu/Debian", "KDE Plasma");

// Menampilkan Output
echo "<h3>Status Instalasi:</h3>";
echo $osLinux->infoInstall();
?>