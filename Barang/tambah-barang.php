<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Barang</h1>
    <form action="proses-tambah-barang.php" method="post">
        <fieldset>
        <br>
        kode barang : <input type="text" name ="kode_brg"><br />
        <br>
        nama barang : <input type="text" name ="nama_brg"><br />
        <br>
        merk : <input type="text" name ="merk"><br />
        <br>
        harga : <input type="number" name ="harga"><br />
        <br>
        jumlah : <input type="text" name ="jumlah"><br />
        <br>

        <button type="submit" name= "submit" value="simpan">simpan</button>
        </fieldset>
    </form>
</body>
</html>