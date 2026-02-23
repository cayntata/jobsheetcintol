<?php
include("../koneksi.php");

$query = "SELECT * FROM `barang`";

$result = mysqli_query($db, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>
    <h1>Data Barang</h1>
    <nav>
        <ul>
            <li><a href="tambah-barang.php">Kembali</a></li>
    </ul>
    <ul>
            <li><a href="tambah-barang.php">[+]Tambah Barang</a></li>
    </ul>
    </nav>
    <br>

    <table border="1">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Merk</th>
                <th>Harga</th>
                <th>Jumlah Persediaan</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM barang";
            $query = mysqli_query($db, $sql);
            while($barang = mysqli_fetch_array($query)) {
                $harga = number_format($barang['harga'], 2, ",", ".");
                echo "<tr>";
                echo "<td>" .$barang['kode_brg']."</td>";
                echo "<td>" .$barang['nama_brg']."</td>";
                echo "<td>" .$barang['merk']."</td>";
                echo "<td>" .$harga . "</td>";
                echo "<td>" .$barang['jumlah']."</td>";
                echo "<td>";
               echo "<a href='form-edit.php?kode_brg=".$barang['kode_brg']."'>Edit</a> | ";
                echo "<a href='hapus-barang.php?kode_brg=".$barang['kode_brg']."'>Hapus</a>";
            }
            ?>
        </tbody>
</body>
</html>