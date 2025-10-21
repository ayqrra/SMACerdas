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

                <h3 class="text-center">Data Siswa Sekolah Cerdas</h3>

                <br>

                <?php
                if (isset($_GET['sukses'])) {
                  echo "<div id='alert-box' style='
                      background-color:#d4edda;
                      color:#155724;
                      padding:10px;
                      border-radius:5px;
                      margin-bottom:10px;
                      text-align:center;
                      font-weight:bold;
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
                        window.history.replaceState({}, document.title, url.pathname);
                      }, 500); 
                    }, 1000); 
                  } else {
                    const url = new URL(window.location);
                    if (url.searchParams.has('sukses')) {
                      url.searchParams.delete('sukses');
                      window.history.replaceState({}, document.title, url.pathname);
                    }
                  }
                });
                </script>

                <div class="card">
                  <form method="GET" class="mb-3 d-flex">
                  <input type="text" name="search" class="form-control" placeholder="Cari Nama atau NIS" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                  <button type="submit" class="btn bg-Button">Cari</button>
                  </form>

                    <div class="card-body">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th scope="col">No.</th>
                            <th scope="col">NIS</th>
                            <th scope="col">Nama Lengkap</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col">Nomor Telepon</th>
                            <th scope="col">Informasi</th>
                            <th scope="col">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php 
                          include('fungsi/koneksi.php');

                          $search = isset($_GET['search']) ? $_GET['search'] : '';
                          $sql = "select * from siswa";

                          if($search != '') {
                            $search = $conn->real_escape_string($search);
                            $sql .= " where nama_lengkap like '%$search%' or nis like '%$search%'";
                          }

                          $sql .= " order by nama_lengkap asc";

                          $aksi = $conn->query($sql);
                          $no = 1;
                          while($row=$aksi->fetch_assoc()) {
                          ?>
                              <tr>
                              <th scope="row"><?php echo $no ?></th>
                              <td><?php echo $row['nis']; ?></td>
                              <td><?php echo $row['nama_lengkap']; ?></td>
                              <td><?php echo $row['kelas']; ?></td>
                              <td><?php echo $row['jenis_kelamin']; ?></td>
                              <td><?php echo $row['nomor_telepon']; ?></td>
                              <td><a href="
                              detail.php?id=<?php echo $row['id_siswa']; ?>
                              " class="btn btn-sm bg-Button">Detail</a></td>
                              <td><a href="
                              edit.php?id=<?php echo $row['id_siswa']; ?>
                              " class="btn btn-sm bg-Button">Edit</a>
                              <a href="fungsi/hapus.php?id=<?php echo $row['id_siswa']; ?>" class="btn btn-sm bg-Button"
                              onclick="return confirm('Apakah yakin ingin menghapus data siswa ini?');">Hapus</a></td>
                              </tr>
                          <?php 
                          $no++;
                          }
                          ?>
                          </tbody>
                      </table>
                    </div>
                  </div>
            </div>
        </div>
    </div>

  </body>

</html>