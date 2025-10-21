<?php
session_start();
if(!isset($_SESSION['id_admin'])) {
  header('location:login.php');
} 
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" integrity="sha384-CfCrinSRH2IR6a4e6fy2q6ioOX7O6Mtm1L9vRvFZ1trBncWmMePhzvafv7oIcWiW" crossorigin="anonymous">

    <title>Data Siswa</title>

    <style>
    .bg-A {
      background-color: #B17457;
    }
    .bg-B {
      background-color: #D8D2C2;
    }
    .bg-C {
      background-color: #FAF7F0;
    }
    .bg-Button {
      background-color: #D8D2C2;
    }
    .bg-Button:hover {
      background-color: #B17457;
    }
    </style>

  </head>

  <body class="bg-C">
    <?php include('tampilan/nav.php'); ?>

    <div class="container py-5">
        <div class="row mb-3">
            <div class="col-md-12 mx-auto">
              <h3 class="text-center">Data Siswa Baru</h3>

              <?php
                if (isset($_GET['error'])) {
                  echo "<div id='alert-box' style='
                      background-color: #f8d7da;
                      color: #721c24;
                      padding: 10px;
                      border-radius: 5px;
                      margin-bottom: 10px;
                      text-align: center;
                      font-weight: bold;
                      transition: opacity 0.5s ease;
                  '>
                      " . htmlspecialchars($_GET['error']) . "
                  </div>";
                }
                ?>

              <?php
                if (isset($_GET['sukses'])) {
                  echo "<div id='alert-box' style='
                      background-color: #d4edda;
                      color: #155724;
                      padding: 10px;
                      border-radius: 5px;
                      margin-bottom: 10px;
                      text-align: center;
                      font-weight: bold;
                      transition: opacity 0.5s ease;
                  '>
                      " . htmlspecialchars($_GET['sukses']) . "
                  </div>";
                }
                ?>

                <script>
                window.addEventListener('DOMContentLoaded', () => {
                  const alertBox = document.getElementById('alert-box');
                
                  if (alertBox) {
                    setTimeout(() => {
                      alertBox.style.opacity = '0';
                      setTimeout(() => {
                        alertBox.remove();
                      
                        const url = new URL(window.location);
                        url.searchParams.delete('sukses');
                        url.searchParams.delete('error');
                        window.history.replaceState({}, document.title, url.pathname);
                      }, 500); 
                    }, 1500); 
                  } else {
                    const url = new URL(window.location);
                    if (url.searchParams.has('sukses') || url.searchParams.has('error')) {
                      url.searchParams.delete('sukses');
                      url.searchParams.delete('error');
                      window.history.replaceState({}, document.title, url.pathname);
                    }
                  }
                });
                </script>

              <br>

                <div class="card">
                    <div class="card-body">

                    <form action="fungsi/baruu.php" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                      <label>NIS</label>
                      <input type="text" name="nis" class="form-control" Required>
                    </div>

                    <div class="mb-3">
                      <label>Nama Lengkap</label>
                      <input type="text" name="nama_lengkap" class="form-control" Required>
                    </div>

                    <div class="mb-3">
                      <label>Kelas</label>
                      <input type="text" name="kelas" class="form-control" Required>
                    </div>

                    <div class="mb-3">
                      <label>Jenis Kelamin</label>
                      <select name="jenis_kelamin" class="form-select" Required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-Laki">Laki-Laki</option>
                        <option value="Perempuan">Perempuan</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label>Tempat Lahir</label>
                      <input type="text" name="tempat_lahir" class="form-control" Required>
                    </div>

                    <div class="mb-3">
                      <label>Tanggal Lahir</label>
                      <input type="date" name="tanggal_lahir" class="form-control" Required>
                    </div>

                    <div class="mb-3">
                      <label>Alamat</label>
                      <textarea name="alamat" class="form-control" cols="30" rows="10" Required></textarea>
                    </div>

                    <div class="mb-3">
                      <label>Nomor Telepon</label>
                      <input type="text" name="nomor_telepon" pattern="[0-9]+" class="form-control" Required>
                    </div>

                    <div class="mb-3">
                      <label>Nama Wali</label>
                      <input type="text" name="nama_wali" class="form-control" Required>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                      <button type="submit" class="btn bg-Button">Simpan</button>
                    </div>

                    </form>

                    </div>
                </div>
                
            </div>
        </div>
    </div>

  </body>

</html>