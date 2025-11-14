<?php
include "koneksi.php";

$id_produk = $_GET['id_produk'];

$sql = "SELECT * FROM produk WHERE id_produk = '$id_produk'";
$query = mysqli_query($koneksi, $sql);
$supplier = "SELECT * FROM supplier";
$kategori = "SELECT * FROM kategori";
$querySupplier = mysqli_query($koneksi, $supplier);
$queryKategori = mysqli_query($koneksi, $kategori);

 
while($produk=mysqli_fetch_assoc($query)) {


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Form Edit</h1>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id_produk" value="<?= $produk['id_produk']?>"
        <label for="">Nama Supplier</label><br>
        <select name="id_supplier" id="">
            <?php
                while($sp = mysqli_fetch_assoc($querySupplier)){ ?>
                    <option value="<?= $sp['id_supplier']?>"><?= $sp['nama_supplier']?></option>
            <?php } ?>
        </select><br>

        <label for="">Kategori</label><br>
        <select name="id_kategori" id="">
            <?php
                while($k = mysqli_fetch_assoc($queryKategori)){ ?>
                    <option value="<?= $k['id_kategori']?>"><?= $k['nama_kategori']?></option>
            <?php } ?>
        </select><br>

        <label for="">Nama Produk</label><br>
        <input type="text" name="nama_produk" value="<?=$produk['nama_produk']?>"><br>

        <label for="">Stok</label><br>
        <input type="number" name="stok" id="" value="<?=$produk['stok']?>"><br>

        <label for="">Harga Beli</label><br>
        <input type="text" name="harga_beli" value="<?=$produk['harga_beli']?>"><br>

        <label for="">Harga Jual</label><br>
        <input type="text" name="harga_jual" value="<?=$produk['harga_jual']?>"><br>
        
        <br>
        <input type="submit" value="Simpan">
    </form>
</body>
</html>
<?php } ?>