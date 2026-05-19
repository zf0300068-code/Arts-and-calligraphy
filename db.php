<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "aura_script";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Connection Failed");
}

?>