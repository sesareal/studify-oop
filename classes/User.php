<?php

require_once 'Database.php';

class User extends Database{

    private $username;
    private $password;

    public function setUsername($username){

        $this->username = $username;
    }

    public function setPassword($password){

        $this->password = $password;
    }

    public function login(){

        $query = mysqli_query(
            $this->conn,
            "SELECT * FROM users
             WHERE username='$this->username'
             AND password='$this->password'"
        );

        return mysqli_num_rows($query) > 0;
    }
}