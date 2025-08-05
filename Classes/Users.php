<?php
include("classes\DB.php");
class User extends DB{

    public function __construct($hostname, $username, $password, $database){
    parent::__construct($hostname, $username, $password, $database);
    $this->connect();
}
    
     public function getAll(){
        return $this->connect()->query("SELECT * FROM users")->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id){
        return $this->connect()->query("SELECT * FROM users where id='$id'")->fetch_assoc();
    }

    public function create($username, $password, $name){
       
        return $this->connect()->query("INSERT INTO users(name, username, password) VALUES ('$name', '$username', '$password')");
    }

    public function update($data){
        $name = $data['name'];
        return $this->connect()->query("UPDATE users SET name = '$name'");
    }

    public function delete($id){
        return $this->connect()->query("DELETE FROM users WHERE id = '$id'");
    }
}
?>