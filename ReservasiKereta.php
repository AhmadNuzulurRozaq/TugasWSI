
<!-- 
    Nama     : AHMAD NUZULUR ROZAQ
    NIM      : E41251107
    Prodi    : Teknik Informatika
    Golongan : C
-->
<?php

    // Class bernama : Ticket Kereta
    class TicketKereta{
        
        // Property (Atribut)
        public $namaKereta, $rute, $hargaTicket, $namaPenumpang, $kodeKursi;

        // Constructor
        public function __construct($namaKereta, $rute, $hargaTicket, $namaPenumpang, $kodeKursi)
        {
            $this->namaKereta = $namaKereta;
            $this->rute = $rute;
            $this->hargaTicket = $hargaTicket;
            $this->namaPenumpang = $namaPenumpang;
            $this->kodeKursi = $kodeKursi;
        }

        // Method dengan fungsi cetakTicket()
        public function cetakTicket()
        {
            /**
             * Ini merupakan variabel agar angka ribuan bisa dibaca dengan mudah.
             * Contoh :
             *          -> Input : 150000
             *          -> Output : 150.000
             */
            $formatRupiah = number_format($this->hargaTicket, 0, ",", ".");
            echo 
            "
                ==========================================<br>
                    TICKET KERETA API | ANR_TRAIN - 2006<br>
                ==========================================<br>
                <ul>
                    <li>Nama Kereta        : <b>{$this->namaKereta}</b></li>
                    <li>Rute               : <b>{$this->rute}</b></li>
                    <li>Harga Ticket       : <b>Rp $formatRupiah</b></li>
                    <li>Nama Penumpang     : <b>{$this->namaPenumpang}</b></li>
                    <li>Kode Kursi         : <b>{$this->kodeKursi}</b></li>
                </ul>
                <hr>  
            ";
        }
    }

    // Kode untuk Object + Datanya
    $penumpang1 = new TicketKereta("XTrains-1", "Jember - Panarukan", 20000, "Ahmad Nuzulur Rozaq", "ATX-01");
    $penumpang1->cetakTicket();

    $penumpang2 = new TicketKereta("XTrains-2", "Jember - Banyuwangi", 18000, "Juve Loiso Novelino", "ATX-04");
    $penumpang2->cetakTicket();

    $penumpang3 = new TicketKereta("XTrains-3", "Jember - Lumajang", 30000, "Rafi Rafsanjani", "ATX-15");
    $penumpang3->cetakTicket();
?>