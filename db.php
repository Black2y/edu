<?php

$servername = "MySQL-8.4";
$username = "root";
$password = "";
$dbname = "edu_practice";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn){
    die("Connection Failed" . mysqli_connect_error());
} else{
     "Sucess";
} ?>