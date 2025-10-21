<?php
session_start();
include('koneksi.php');

$nis=$_POST['nis'];
$nama_lengkap=$_POST['nama_lengkap'];
$kelas=$_POST['kelas'];
$jenis_kelamin=$_POST['jenis_kelamin'];
$tempat_lahir=$_POST['tempat_lahir'];
$tanggal_lahir=$_POST['tanggal_lahir'];
$alamat=$_POST['alamat'];
$nomor_telepon=$_POST['nomor_telepon'];
$nama_wali=$_POST['nama_wali'];

if (empty($nis) || 
    empty($nama_lengkap) || 
    empty($kelas) || 
    empty($jenis_kelamin) || 
    empty($tempat_lahir) || 
    empty($tanggal_lahir) || 
    empty($alamat) || 
    empty($nomor_telepon) || 
    empty($nama_wali)) {
  header("Location: ../baru.php?error=Semua wajib diisi!");
  exit;
}

if (!is_numeric($nomor_telepon)) {
  header("Location: ../baru.php?error=Nomor telepon hanya boleh angka!");
  exit;
}

if ($tanggal_lahir > date('Y-m-d')) {
  header("Location: ../baru.php?error=Tanggal lahir tidak boleh melebihi hari ini!");
  exit;
}

$cek = mysqli_query($conn, "select * from siswa where nis='$nis'");
if (mysqli_num_rows($cek) > 0) {
  header("Location: ../baru.php?error=NIS sudah terdaftar!");
  exit;
}

$sql="insert into siswa 
      (id_siswa,
      nis,
      nama_lengkap,
      kelas,
      jenis_kelamin,
      tempat_lahir,
      tanggal_lahir,
      alamat,
      nomor_telepon,
      nama_wali) 
    values 
      ('$_SESSION[id_siswa]',
      '$nis',
      '$nama_lengkap',
      '$kelas',
      '$jenis_kelamin',
      '$tempat_lahir',
      '$tanggal_lahir',
      '$alamat',
      '$nomor_telepon',
      '$nama_wali')" ;

$aksi=$conn->query($sql);

if ($aksi == true) {
    header('location:../baru.php?sukses=Data siswa baru telah disimpan!');
    exit;
}