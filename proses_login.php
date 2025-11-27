<?php

session_start();

include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE username = '$username' && password = md5('$password') ";
$query = mysqli_query($koneksi, $sql);

while($user = mysqli_fetch_assoc($query)){
    $id_user = $user['id_user'];
}

if(mysqli_num_rows($query)== 1){
    $_SESSION['id_user'] = $id_user;
    header("location:index.php");
}else{
    header("location:login.php");
}

?>