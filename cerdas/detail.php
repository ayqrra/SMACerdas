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
    </style>

  </head>

  <body class="bg-C">
    <?php include('tampilan/nav.php'); ?>

    <div class="container py-5">
        <div class="row mb-3">
            <div class="col-md-12 mx-auto">

            <h3 class="text-center">Informasi Detail</h3>

              <br>

                  <div class="card">
                    <div class="card-body">

                        <?php include('fungsi/koneksi.php');
                        $id=$_GET['id'];
                        $cek= "select * from siswa where id_siswa='$id'";
                        $aksi=$conn->query($cek);
                        $row=$aksi->fetch_assoc();
                        ?>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            NIS
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['nis']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Nama Lengkap
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['nama_lengkap']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Kelas
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['kelas']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Jenis Kelamin
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['jenis_kelamin']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Tempat Lahir
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['tempat_lahir']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Tanggal Lahir
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['tanggal_lahir']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Alamat
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['alamat']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Nomor Telepon
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['nomor_telepon']; ?>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Nama Wali
                          </div>
                          <div class="col-md-4">
                            : <?php echo $row['nama_wali']; ?>
                          </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

  </body>

</html>