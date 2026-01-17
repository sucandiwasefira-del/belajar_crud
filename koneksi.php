<?php
$host ="localhost";
$port ="";
$user ="root";
$password ="";
$database ="belajarcrud";

$conn = mysqli_connect($host, $user, $password, $database, 3307);

if (!$conn){
    die("koneksi gagal:" . mysqli_connect_error());
}
?>
