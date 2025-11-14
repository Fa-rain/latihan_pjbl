<?php

include 'koneksi.php';
$supplier = "SELECT * FROM supplier";
$kategori = "SELECT * FROM kategori";
$querySupplier = mysqli_query($koneksi, $supplier);
$queryKategori = mysqli_query($koneksi, $kategori);

if($supplier)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
</head>
<body>
    <h1>Form Tambah Data</h1>
    <form action="proses_tambah.php" method="post">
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
        <input type="text" name="nama_produk"><br>

        <label for="">Stok</label><br>
        <input type="number" name="stok" id=""><br>

        <label for="">Harga Beli</label><br>
        <input type="text" name="harga_beli"><br>

        <label for="">Harga Jual</label><br>
        <input type="text" name="harga_jual"><br>
        
        <br>
        <input type="submit" value="Tambah">
    </form>
</body>
</html>