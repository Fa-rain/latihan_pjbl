<?php

session_start();

include 'koneksi.php';

if(!isset($_SESSION['id_user'])){
    header("location:login.php");
}

$sql = "SELECT * FROM produk";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
</head>
<body>
    <h1>Tampil Data</h1>
    <br>
    <button><a href="tambah.php">Tambah Data</a></button><br><br>
    <table border = '1'>
        <tr>
            <th>Id Produk</th>
            <th>Id Supplier</th>
            <th>Id Kategori</th>
            <th>Nama Produk</th>
            <th>Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Aksi</th>
        </tr>
        <?php while($produk = mysqli_fetch_assoc($query)){?>
            <tr>
                <td><?=$produk['id_produk']?></td>
                <td><?=$produk['id_supplier']?></td>
                <td><?=$produk['id_kategori']?></td>
                <td><?=$produk['nama_produk']?></td>
                <td><?=$produk['stok']?></td>
                <td><?=$produk['harga_beli']?></td>
                <td><?=$produk['harga_jual']?></td>
                <td>
                    <button><a href="edit.php?id_produk=<?= $produk['id_produk']?>">Edit</a></button>
                    <button><a href="hapus.php?id_produk=<?= $produk['id_produk']?>">Hapus</a></button>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>