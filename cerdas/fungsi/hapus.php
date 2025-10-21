<?php
session_start();
include('koneksi.php');

if(!isset($_SESSION['id_admin'])) {
    header('location:login.php');
    exit;
}

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "delete from siswa where id_siswa = $id";

    if($conn->query($sql)) {
        header("location:../index.php?sukses=Data siswa berhasil dihapus");
    }
}
?>