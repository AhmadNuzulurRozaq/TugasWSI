<?php

    abstract class Pengguna {
        private $username, $password, $role;

        public function __construct($username, $password, $role)
        {
            $this->username = $username;
            $this->password = $password;
            $this->role = $role;
        }

        public function getUsername(){
            return $this->username;
        }

        public function getRole(){
            return $this->role;
        }

        public function checkPassword($inputPassword){
            return $this->password === $inputPassword;
        }
    }

    class Admin extends Pengguna{

        public $dataKelas = [];

        public function __construct($username, $password, $role)
        {
            parent::__construct($username, $password, "admin");
        }

        public function tambahDataKelas($namaKelas){
            $this->dataKelas[] = $namaKelas;
            echo "Data Kelas {$namaKelas} berhasil ditambahkan. \n";
        }

        public function tambahUser($username, $password, $role){
            
        }
    }

    $dataPengguna = [];

    while(True){
        echo "1. Buat Akun Admin \n";
        echo "2. Login \n";
        echo "3. Keluar \n";

        $pilihan = readline("Pilih 1-3 : ");

        if ($pilihan == 1){
            $inUser = readline("Input Username : ");
            $inPassword = readline("Input Password : ");
            $inRole = "admin";

            $dataPengguna [] = new Admin($inUser, $inPassword, $inRole);
            echo "Akun Admin Berhasil dibuat. \n";
        }

        if ($pilihan == 2){
            
            $inUser = readline("Username : ");
            $inPassword = readline("Password : ");

            $loginBerhasil = false;
            $userAktif = null;

            foreach ($dataPengguna as $user){
                if ($user->getUsername() === $inUser && $user->checkPassword($inPassword)){
                    $loginBerhasil = true;
                    $userAktif = $user;
                    break;
                }
            }

            if ($loginBerhasil){
                if ($userAktif->getRole() == "admin"){

                    $inputKelas = readline("Masukkan Nama Kelas : ");
                }
            }
            
        }


    }

?>