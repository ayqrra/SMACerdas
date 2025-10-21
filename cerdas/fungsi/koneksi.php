<?php 
$host="localhost";
$user="root";
$password="";
$db="cerdas";
$conn=new mysqli($host,$user,$password,$db);
if(mysqli_connect_error()) {
    echo "Koneksi Gagal" . mysqli_connect_error();
}