<?php
include("../koneksi.php");

if(isset($_POST['submit'])){

    $kodetrx = $_POST['kode_transaksi'];
    $kodebrg = $_POST['kode_brg'];
    $nama = $_POST['nama_brg'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $tothrg = $_POST['total_bayar'];
    $tgl = $_POST['tanggal'];
    
    $sql ="UPDATE transaksi SET kode_brg='$kodebrg', nama_brg='$nama', harga='$harga', jumlah='$jumlah',total_bayar='$tothrg', tanggal='$tgl'
    WHERE kode_transaksi='$kodetrx'";


    $query = mysqli_query($db, $sql);

     if($result){
        header("Location: data-transaksi.php");
        exit();
    } else {
        echo "Gagal mengubah data transaksi.";
    }

} else {
    die("Akses dilarang...");
}
?>