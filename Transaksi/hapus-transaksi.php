<?php
include '../koneksi.php';

if(isset($_GET['kode_transaksi'])){

    $kode_transaksi = $_GET['kode_transaksi'];

    // karena tipe varchar wajib pakai tanda kutip
    $sql = "DELETE FROM transaksi WHERE kode_transaksi='$kode_transaksi'";
    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: data-transaksi.php');
        exit();
    } else {
        die("Gagal menghapus data...");
    }

} else {
    die("Akses dilarang...");
}
?>