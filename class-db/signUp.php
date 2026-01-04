<?php

class Signup extends dbh{
    private $username;
    private $pwd;

    public function __construct($username, $pwd){
        $this-> username = $username;
        $this-> pwd = $pwd;
    }

    private function insertUser(){
        $query = "INSERT INTO users ('username', 'pwd') VALUES (:username, :pwd);";
        $stmt = $this->connect()->prepare($query);
        $stmt-> bindParam(":username", $this->username);
        $stmt-> bindParam(":pwd", $this->pwd);
        $stmt->execute();
    }

    private function isSubmitEmpty(){
        if(isset($this->username) && isset($this->pwd)){
            return false;
        } else{
            return true;
        }
    }

    public function signUpUser(){
        //ERROR HANDLERS
        if($this->isSubmitEmpty()){
            header("Location: " . $_SERVER["DOCUMENT_ROOT"] . "/index.php");
            die();
        }

        //NO ERRORS
        $this->insertUser();
    }
}