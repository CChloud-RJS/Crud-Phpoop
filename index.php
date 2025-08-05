<?php

include("classes/Users.php");

$user = new User("localhost", "root", "","authoop58");
var_dump($user->getAll()) ;
var_dump($user->getById(1));

?>