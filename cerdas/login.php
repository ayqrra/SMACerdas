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

    <div class="container d-flex justify-content-center align-items-center vh-100">

        <!-- bagian content website -->
        <div class="row w-100">
            <div class="col-md-4 mx-auto">
              <div class="card shadow">
              <div class="card-body">
              <h4 class="text-center">Log-In</h4>
              <form action="fungsi/masuk.php" method="POST">
                <?php
                if(isset($_GET['gagal'])){ ?>
               <div class="alert alert-danger" role="alert">
                <?php echo $_GET['gagal']; ?>
               </div> 
                <?php
                } ?>
                <div class="mb-4">
                  <label for="">Username</label>
                  <input type="text" name="username" class="form-control">
                </div>
                <div class="mb-4">
                  <label>Password</label>
                  <input type="password" name="password" class="form-control ">
                </div>
                <button type="submit" class="btn bg-B">Masuk</button>
              </form>
              </div>
              </div>
          </div>
        </div>
        <!-- bagian penutup -->
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  </body>

</html>