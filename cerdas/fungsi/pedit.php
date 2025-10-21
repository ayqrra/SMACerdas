<?php
include('koneksi.php');

if (isset($_POST['update'])) {
    $id = $_POST['id_siswa'];
    $nis = $_POST['nis'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $kelas = $_POST['kelas'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $nama_wali = $_POST['nama_wali'];

    $sql = "UPDATE siswa 
            SET 
                nis='$nis', 
                nama_lengkap='$nama_lengkap', 
                kelas='$kelas',
                jenis_kelamin='$jenis_kelamin', 
                tempat_lahir='$tempat_lahir', 
                tanggal_lahir='$tanggal_lahir', 
                alamat='$alamat', 
                nomor_telepon='$nomor_telepon', 
                nama_wali='$nama_wali' 
            WHERE id_siswa='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../index.php?id_siswa=$id&sukses=" . urlencode("Data berhasil diupdate!"));
        exit;
    } else {
        header("Location: ../index.php?id_siswa=$id&error=" . urlencode("Gagal update data: " . $conn->error));
        exit;
    }
} 
?>
