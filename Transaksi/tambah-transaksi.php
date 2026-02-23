<?php
include ("../koneksi.php");
$query = "SELECT kode_brg, nama_brg, harga FROM barang";
$result = mysqli_query($db, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
</head>
<body>
    <h1>Tambah transaksi</h1>
    <form action="proses-transaksi.php" method="post">
        <fieldset>
             <br>
        kode transaksi : <input type="text" name ="kode_transaksi"></br>
        <br>
        kode barang : 
        <select name="kode_brg" id="kode-brg">
            <option value="" disabled selected>--pilih kode barang--</option>--
            <?php
            while($barang = mysqli_fetch_array($result)) {
                echo "<option value=". $barang['kode_brg']
                ." data-nama = ".$barang['nama_brg']
                ." data-harga = ".$barang['harga'].">"
                . $barang['kode_brg']." -" . $barang['nama_brg']."</option>";
            }
            ?>

</select>
            <br />
        <br>
        nama barang : <input type="text" name ="nama_brg" id="nama_brg" readonly></br>
        <br>
        harga barang : <input type="text" name ="harga_brg" id="harga_brg" readonly></br>
        <br>
        jumlah : <input type="text" name ="jumlah"></br>
        <br>
        total harga : <input type="text" name ="total_bayar" readonly></br>
        <br>
        tanggal : <input type="date" name ="tanggal"></br>
        <button type="submit" name= "submit" value="simpan">simpan</button>

        </fieldset>
    </form>
</body>
</html>
<script>
    document.querySelector('select').addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        document.getElementById('nama_brg').value = selectedOpt.dataset.nama;
        document.getElementById('harga_brg').value = selectedOpt.dataset.harga;
    });

    document.querySelector('input[name="jumlah"]').addEventListener('input', function() {
        const harga =document.getElementById('harga_brg').value;
        const jumlah = this.value;
        const total_harga = harga * jumlah;
        document.querySelector('input[name="total_bayar"]').value = total_harga;
    });
</script>