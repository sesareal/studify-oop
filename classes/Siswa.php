<?php

require_once 'Database.php';

class Siswa extends Database{

    private $nama;
    private $kelas;

    

    public function setNama($nama){

        $this->nama = $nama;
    }

    public function setKelas($kelas){

        $this->kelas = $kelas;
    }

    public function tambahSiswa(){

        mysqli_query(
            $this->conn,
            "INSERT INTO siswa
            VALUES(
            NULL,
            '$this->nama',
            '$this->kelas'
            )"
        );
    }

    public function tampilSiswa(){

        return mysqli_query(
            $this->conn,
            "SELECT * FROM siswa"
        );
    }
    
    public function getSiswaById($id){

    return mysqli_query(
        $this->conn,
        "SELECT * FROM siswa
        WHERE id='$id'"
        );
    }

    public function updateSiswa($id){

    mysqli_query(
        $this->conn,
        "UPDATE siswa
        SET
        nama='$this->nama',
        kelas='$this->kelas'
        WHERE id='$id'"
        );
    }

    public function hapusSiswa($id){

    mysqli_query(
        $this->conn,
        "DELETE FROM siswa
        WHERE id='$id'"
        );
    }
}