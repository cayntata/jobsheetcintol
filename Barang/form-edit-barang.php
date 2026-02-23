<?php
include("../koneksi.php");

if(isset($_GET['kode_brg'])){
    $kode_brg = $_GET['kode_brg'];
    $query = "SELECT * FROM barang WHERE kode_brg=$kode_brg";
    $result = mysqli_query($db, $query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Barang</h1>
    <form action="proses-barang.php" method="post">
        <?php 
        if( mysqli_num_rows($result)==1){
            while($row = mysqli_fetch_array($result)){

           
        ?>
        <fieldset>
        <br>
        kode barang : <input type="text" name ="kode_brg" value="<?php echo $row['kode_brg']?>"></br>
        <br>
        nama barang : <input type="text" name ="nama_brg"></br>
        <br>
        merk : <input type="text" name ="merk"></br>
        <br>
        harga : <input type="text" name ="harga"></br>
        <br>
        jumlah : <input type="text" name ="jumlah"></br>
        <button type="submit" name= "submit" value="simpan">simpan</button>

        </fieldset>
        <?php
         }
        }
        ?>
    </form>
</body>
</html>