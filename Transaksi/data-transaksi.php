<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
</head>
<body>

<h1>Data Transaksi</h1>

<nav>
    <a href="tambah-transaksi.php">[+] Tambah Transaksi</a>
</nav>
<br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Kode Transaksi</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total Bayar</th>
            <th>Tanggal</th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM transaksi";
        $query = mysqli_query($db, $sql);

        if (mysqli_num_rows($query) > 0) {
            while ($transaksi = mysqli_fetch_assoc($query)) {
                $harga = number_format($transaksi['harga'], 0, ',', '.');
                $total = number_format($transaksi['total_bayar'], 0, ',', '.');

                echo "<tr>";
                echo "<td>{$transaksi['kode_transaksi']}</td>";
                echo "<td>{$transaksi['kode_brg']}</td>";
                echo "<td>{$transaksi['nama_brg']}</td>";
                echo "<td>Rp {$harga}</td>";
                echo "<td>{$transaksi['jumlah']}</td>";
                echo "<td>Rp {$total}</td>";
                echo "<td>{$transaksi['tanggal']}</td>";
                echo "<td>
                        <a href='form-edit.php?kode_transaksi={$transaksi['kode_transaksi']}'>Edit</a> |
                        <a href='hapus-transaksi.php?kode_transaksi={$transaksi['kode_transaksi']}' 
                           onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8' align='center'>Data belum ada</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
