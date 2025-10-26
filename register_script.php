<?php

require_once('db.php');

$login = $_POST['login'];
$password = $_POST['password'];
$LNS = $_POST['LNS'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "INSERT INTO `users` (login,password,LNS,email,phone) VALUES ('$login', '$password', '$LNS', '$email', '$phone')";

$conn -> query($sql);

?>