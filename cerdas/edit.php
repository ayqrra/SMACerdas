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
              
            <h3 class="text-center">Edit Informasi</h3>
              
              <br>

                <div class="card">
                    <div class="card-body">

                        <br>

                        <?php include('fungsi/koneksi.php');
                        $id=isset($_GET['id']) ? $_GET['id'] : '';
                        $cek= "select * from siswa where id_siswa='$id'";
                        $aksi=$conn->query($cek);
                        $row=$aksi->fetch_assoc();
                        ?>

                        <form action="fungsi/pedit.php" method="post">
                            <input type="hidden" name="id_siswa" value="<?php echo isset($row['id_siswa']) ? $row['id_siswa'] : ''; ?>">


                        <div class="row mb-3">
                          <div class="col-md-4">
                            NIS
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="nis" value="<?php echo isset($row['nis']) ? $row['nis'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Nama Lengkap
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="nama_lengkap" value="<?php echo isset($row['nama_lengkap']) ? $row['nama_lengkap'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Kelas
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="kelas" value="<?php echo isset($row['kelas']) ? $row['kelas'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Jenis Kelamin
                          </div>
                            <div class="col-md-4">
                            :
                            <select name="jenis_kelamin">
                            <option value="<?php echo isset($row['jenis_kelamin']) ? $row['jenis_kelamin'] : ''; ?>"><?php echo isset($row['jenis_kelamin']) ? $row['jenis_kelamin'] : ''; ?></option>
                            <option value="Laki-Laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                            </select>
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Tempat Lahir
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="tempat_lahir" value="<?php echo isset($row['tempat_lahir']) ? $row['tempat_lahir'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Tanggal Lahir
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="date" name="tanggal_lahir" value="<?php echo isset($row['tanggal_lahir']) ? $row['tanggal_lahir'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Alamat
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="alamat" value="<?php echo isset($row['alamat']) ? $row['alamat'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Nomor Telepon
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="nomor_telepon" pattern="[0-9]+" value="<?php echo isset($row['nomor_telepon']) ? $row['nomor_telepon'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-4">
                            Nama Wali
                          </div>
                            <div class="col-md-4">
                            :
                            <input type="text" name="nama_wali" value="<?php echo isset($row['nama_wali']) ? $row['nama_wali'] : ''; ?>">
                                <div class="mb-3">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" name="update" class="btn bg-Button">Simpan</button>
                        </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

  </body>

</html>