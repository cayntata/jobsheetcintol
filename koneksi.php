<?php
$sever = "localhost";
$user = "root";
$password = "";
$database = "penjualan_online";


$db = mysqli_connect($sever, $user, $password, $database);


if(!$db) {
    die("Gagal terhubung dengan database : " . mysqli_connect_error());

}
?>