<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "alfa_login";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn){
    die("koneksi gagal: ". mysqli_connect_error());
}
?>