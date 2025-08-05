<?php

    class DB{

        public $hostname;
        public $username;
        public $password;
        public $database;
        public function __construct($hostname, $username, $password, $database){
            $this->hostname = $hostname;
            $this->username = $username;
            $this->password = $password;
            $this->database = $database;
        }


        public function connect(){
            return mysqli_connect($this->hostname, $this->username, $this->password, $this->database);
        }

        public function getUser(){
            return $this->connect()->query("SELECT * FROM User") -> fetch_all(MYSQLI_ASSOC);  
        }

        public function getUserById($id){
            return $this->connect()->query("SELECT * FROM Users WHERE id ='$id'") -> fetch_assoc();
        }
    }

?>