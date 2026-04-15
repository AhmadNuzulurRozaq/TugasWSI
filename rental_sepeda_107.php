<?php
    class SepedaRental{
        var $id;
        var $merek;
        var $tipe;
        var $hargaPerJam;
        var $tersedia;
        var $penyewa;
        var $durasiTerpakai;
    
        public function __construct($id, $merek, $tipe, $hargaPerJam, $tersedia = true)
        {
            $this->id = $id;
            $this->merek = $merek;
            $this->tipe = $tipe;
            $this->hargaPerJam = $hargaPerJam;
            $this->tersedia = $tersedia;
            $this->penyewa = "";
            $this->durasiTerpakai = 0;
        }

        public function tampilkanInfo(){
            echo "<b>Jasa Rental Sepeda</b> <br>";
            echo "---------------------------------<br>";
            echo "-> Id Sepeda : " . $this->id . "<br>";
            echo "-> Merk Sepeda : " . $this->merek . "<br>";
            echo "-> Tipe Sepeda : " . $this->tipe . "<br>";
            echo "-> Harga Per Jam : " . $this->hargaPerJam . "<br>";
            $status = $this->tersedia ? "Ya (Tersedia)" : "Tidak (Sedang disewa)";
            echo "-> Tersedia : " . $status . "<br>";
            echo "-> Penyewa : " . $this->penyewa . "<br>";
            echo "-> Durasi Pemakaian : " . $this->durasiTerpakai . "<br>";
        }

        public function sewa($namaPenyewa, $jam){
            if ($jam <= 0 ){
                return "Error, nilai tidak valid <br>";
            }

            if ($this->tersedia === false){
                return "Tidak tersedia, Sepeda sedang dipakai oleh : " . $this->penyewa . "<br>";
            }

            if ($this->tersedia === true && $jam > 0){
                $this->tersedia = false;
                $this->penyewa = $namaPenyewa;
                $this->durasiTerpakai = $jam;
                return "Sukses: Sepeda berhasil disewa oleh : " .  $this->penyewa . "<br>";
            }
        }
        
        public function hitungBiaya(){
            if ($this->durasiTerpakai == 0){
                return 0;
            }
            return $this->hargaPerJam * $this->durasiTerpakai;
        }

        public function kembalikan(){
            if ($this->tersedia === true){
                return "Status sepeda tidak ada yang dipinjam <br>";
            } else {
                $totalbiaya = $this->hitungBiaya();
                $nama = $this->penyewa;
                $this->tersedia = true;
                $this->penyewa = "";
                $this->durasiTerpakai = 0;
                return "Sukses: Sepeda oleh : " . $nama .  " telah dikembalikan. Total biaya Rp " .number_format($totalbiaya, 0, ',', '.'). "<br><br>";
            }

        }
    }

    $sepeda1 = new SepedaRental("S-001", "Polygon", "Sepeda Gunung", 20000);
    $sepeda1->tampilkanInfo();

    echo "<br>";

    echo $sepeda1->sewa("Nuzul", 1);
    $sepeda1->tampilkanInfo();

    echo "<br>";

    echo $sepeda1->kembalikan();
    $sepeda1->tampilkanInfo();
    
?>