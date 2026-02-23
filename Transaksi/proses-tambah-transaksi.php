<?php
include("../koneksi.php");

if(isset($_POST['submit'])) {
       $kodetrx = $_POST['kode_trx'];
    $kode = $_POST['kode_brg'];
    $nama = $_POST['nama_brg'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total = $_POST['total_bayar'];
    $tanggal = $_POST['tanggal']; 

   $sql = "INSERT INTO transaksi (kode_transaksi, kode_brg, nama_brg, harga, jumlah, total_bayar, tanggal)
    VALUES ('$kodetrx', '$kodebrg', '$nama', '$harga', '$jumlah', '$total', '$tanggal')";
    
    $query = mysqli_query($db, $sql);
    if ($query) {
        echo "<script>alert('Data Berhasil di Simpan');</script>";
        header("Location: data-transaksi.php");
    } else {
        echo "<script>alert('Data Gagal di Simpan');</script>";
        header("Location: tambah-transaksi.php");
    }
    }
    ?>
 