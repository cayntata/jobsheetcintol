<?php
include "../koneksi.php";

if(isset($_POST['submit'])) {
    $kode = $_POST['kode-barang'];
    $nama = $_POST['nama-barang'];
    $merk = $_POST['merk-barang'];
    $harga = $_POST['harga-barang'];
    $jumlah = $_POST['jumlah-barang'];


$sql = "UPDATE barang SET
nama_barang='$nama', merk='$merk', harga='$harga',
jumlah='$jumlah' WHERE kode_barang='$kode'";

$query = mysqli_query($db, $sql);

if ($query) {
    echo "<script>alert('Data Berhasil di Simpan');</script>";
    header("Location: data-barang.php");
} else {
    echo "<script>alert('Data Gagal di Simpan');</script>";
    header("Location: form-edit-barang.php");
}
}
?>