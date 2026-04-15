<?php

    class Orang {
        protected $nama;

        public function __construct($nama) {
            $this->nama = $nama;
        }

        public function getNama() {
            return $this->nama;
        }
    }

    class TenagaMedis extends Orang {
        protected $idPegawai;

        public function __construct($nama, $idPegawai) {
            parent::__construct($nama); 
            $this->idPegawai = $idPegawai;
        }

        public function getIdPegawai() {
            return $this->idPegawai;
        }
    }

    class Dokter extends TenagaMedis {
        private $spesialisasi;

        public function __construct($nama, $idPegawai, $spesialisasi) {
            parent::__construct($nama, $idPegawai);
            $this->spesialisasi = $spesialisasi;
        }

        public function periksaDanBeriObat(Pasien $pasien, $diagnosis, $obat) {
            $catatan = "Diperiksa oleh dr. {$this->nama} | Diagnosis: $diagnosis | Obat: $obat <br>";
            $pasien->tambahRiwayatMedis($catatan);
            return "Tindakan: dr. {$this->nama} telah memeriksa dan memberikan obat kepada pasien {$pasien->getNama()}. <br>";
        }
    }

    class Perawat extends TenagaMedis {
        private $ruangan;

        public function __construct($nama, $idPegawai, $ruangan) {
            parent::__construct($nama, $idPegawai);
            $this->ruangan = $ruangan;
        }
    }

    class Pasien extends Orang {
        private $riwayatMedis = [];
        private $statusRawatInap = false; 

        public function tambahRiwayatMedis($catatan) {
            $this->riwayatMedis[] = $catatan;
        }

        public function getRiwayatMedis() {
            return $this->riwayatMedis;
        }

        public function admit() {
            $this->statusRawatInap = true;
            return "Status: {$this->nama} telah masuk rawat inap (Admit). <br>";
        }

        public function discharge() {
            $this->statusRawatInap = false;
            return "Status: {$this->nama} telah pulang/keluar dari rawat inap (Discharge). <br>";
        }

        public function getStatusRawatInap() {
            return $this->statusRawatInap ? "Dirawat Inap" : "Rawat Jalan / Pulang <br>";
        }
    }

    class RumahSakit {
        private $daftarDokter = [];
        private $daftarPerawat = [];
        private $daftarPasien = [];

        public function tambahDokter(Dokter $dokter) {
            $this->daftarDokter[] = $dokter;
        }

        public function tambahPerawat(Perawat $perawat) {
            $this->daftarPerawat[] = $perawat;
        }

        public function tambahPasien(Pasien $pasien) {
            $this->daftarPasien[] = $pasien;
        }

        public function tampilkanTenagaMedis() {
            echo "=== DAFTAR TENAGA MEDIS === <br>";
            echo "Dokter: <br>";
            foreach ($this->daftarDokter as $d) {
                echo "- " . $d->getNama() . " (ID: " . $d->getIdPegawai() . ") <br>";
            }
            echo "Perawat: <br>";
            foreach ($this->daftarPerawat as $p) {
                echo "- " . $p->getNama() . " (ID: " . $p->getIdPegawai() . ") <br>";
            }
            echo "<br>";
        }

        public function tampilkanPasien() {
            echo "=== DAFTAR PASIEN === <br>";
            foreach ($this->daftarPasien as $p) {
                echo "- " . $p->getNama() . " | Status: " . $p->getStatusRawatInap() . "<br>";
                echo "  Riwayat Medis: <br>";
                $riwayat = $p->getRiwayatMedis();
                if (empty($riwayat)) {
                    echo "    (Belum ada riwayat medis) <br>";
                } else {
                    foreach ($riwayat as $r) {
                        echo "    * " . $r . "<br>";
                    }
                }
            }
            echo "\n";
        }
    }

    $rs = new RumahSakit();

    $dokter1 = new Dokter("Andi", "DKT-001", "Penyakit Dalam");
    $perawat1 = new Perawat("Siti", "PRW-001", "Mawar");
    $pasien1 = new Pasien("Budi");

    $rs->tambahDokter($dokter1);
    $rs->tambahPerawat($perawat1);
    $rs->tambahPasien($pasien1);

    $rs->tampilkanTenagaMedis();

    echo $pasien1->admit();

    echo $dokter1->periksaDanBeriObat($pasien1, "Demam Berdarah", "Paracetamol & Infus");

    $rs->tampilkanPasien();

    echo $pasien1->discharge();
    $rs->tampilkanPasien();

?>