<?php
session_start();
include('koneksi.php');
$username=$_POST['username'];
$password=$_POST['password'];
$sql="select * from admin where username='$username' and password='$password'";
$aksi = $conn->query($sql);
$banyak = $aksi->num_rows;

if($banyak >= 1){
    $isi=$aksi->fetch_assoc();
    $_SESSION['id_admin']=$isi['id_admin'];
    $_SESSION['username']=$isi['username'];

    header('location:../index.php');
}
else {
    header('location:../login.php?gagal=Username atau Password Salah!');
}