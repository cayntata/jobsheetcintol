<?php
include("../koneksi.php");

if(isset($_POST['submit'])) {
    $kode = $_POST['kode_brg'];
    $nama = $_POST['nama_brg'];
    $merk = $_POST['merk'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];

    $query = "INSERT INTO barang 
     VALUES ('$kode', '$nama', '$merk', '$harga', '$jumlah')";

    $result = mysqli_query($db, $query);

    if($result) {
        echo "<script>alert('Data Berhasil Di Simpan');</script>";
        header("Location: data-barang.php");
    } else {
         echo "<script>alert('Data Gagal Di Simpan');</script>";
        header("Location: tambah-barang.php");
    }
}