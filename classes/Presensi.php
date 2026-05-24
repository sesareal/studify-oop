<?php

require_once 'Database.php';

class Presensi extends Database{

    private $id_siswa;
    private $tanggal;
    private $status;

    public function setIdSiswa($id){

        $this->id_siswa = $id;
    }

    public function setTanggal($tanggal){

        $this->tanggal = $tanggal;
    }

    public function setStatus($status){

        $this->status = $status;
    }

    public function tambahPresensi(){

        mysqli_query(
            $this->conn,
            "INSERT INTO presensi
            VALUES(
            NULL,
            '$this->id_siswa',
            '$this->tanggal',
            '$this->status'
            )"
        );
    }

    public function tampilPresensi(){

        return mysqli_query(
            $this->conn,
            "SELECT presensi.*,
            siswa.nama
            FROM presensi
            JOIN siswa
            ON presensi.id_siswa=siswa.id"
        );
    }
}