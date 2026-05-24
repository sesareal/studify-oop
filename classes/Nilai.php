<?php

require_once 'Database.php';

class Nilai extends Database{

    private $id_siswa;
    private $uh1;
    private $uh2;
    private $uh3;
    private $uts;
    private $uas;

    public function setIdSiswa($id){

        $this->id_siswa = $id;
    }

    public function setUh1($uh1){

        $this->uh1 = $uh1;
    }

    public function setUh2($uh2){

        $this->uh2 = $uh2;
    }

    public function setUh3($uh3){

        $this->uh3 = $uh3;
    }

    public function setUts($uts){

        $this->uts = $uts;
    }

    public function setUas($uas){

        $this->uas = $uas;
    }

    public function tambahNilai(){

        mysqli_query(
            $this->conn,
            "INSERT INTO nilai
            VALUES(
            NULL,
            '$this->id_siswa',
            '$this->uh1',
            '$this->uh2',
            '$this->uh3',
            '$this->uts',
            '$this->uas'
            )"
        );
    }

    public function tampilNilai(){

        return mysqli_query(
            $this->conn,
            "SELECT nilai.*,
            siswa.nama
            FROM nilai
            JOIN siswa
            ON nilai.id_siswa=siswa.id"
        );
    }
}