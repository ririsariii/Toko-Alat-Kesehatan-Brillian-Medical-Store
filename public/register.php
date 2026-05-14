<?php 
include_once '../config/db.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrasi Pengguna - Toko Kesehatan</title>

  <!-- Fonts & Styles -->
  <link href="../admin/templates/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,700" rel="stylesheet">
  <link href="../admin/templates/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

  <div class="container">
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <div class="row">
              <!-- Gambar / Logo -->
              <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <img src="../assets/img/logo_brillian.png" alt="Logo Toko" class="img-fluid" style="max-height: 600px;">
              </div>

              <!-- Form Registrasi -->
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="text-center mb-4">
                    <h1 class="h4 text-gray-900">Register - Brillian Medical Store</h1>
                  </div>
                  <form class="user" method="POST" action="proses_register.php" id="form-register">

                    <div class="form-group">
                      <input type="text" name="username" class="form-control form-control-user" placeholder="Username" required>
                    </div>

                    <div class="form-group">
                      <input type="email" name="email" class="form-control form-control-user" placeholder="Email" required>
                    </div>

                    <div class="form-group row">
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                      </div>
                      <div class="col-sm-6">
                        <input type="password" name="retype_password" class="form-control form-control-user" placeholder="Retype Password" required>
                      </div>
                    </div>

                    <div class="form-group">
                      <label class="small text-gray-700">Tanggal Lahir</label>
                      <input type="date" name="date_of_birth" class="form-control" required>
                    </div>

                    <div class="form-group">
                      <label class="small text-gray-700">Gender</label><br>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="male" required>
                        <label class="form-check-label">Male</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="female">
                        <label class="form-check-label">Female</label>
                      </div>
                    </div>

                    <div class="form-group">
                      <textarea name="address" class="form-control" rows="2" placeholder="Alamat" required></textarea>
                    </div>

                    <div class="form-group row">
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="text" name="city" class="form-control form-control-user" placeholder="Kota" required>
                      </div>
                      <div class="col-sm-6">
                        <input type="text" name="contact_no" class="form-control form-control-user" placeholder="No HP" required>
                      </div>
                    </div>

                    <div class="form-group">
                      <input type="email" name="paypal_id" class="form-control form-control-user" placeholder="PayPal ID" required>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary btn-user btn-block">Register</button>
                    <button type="reset" class="btn btn-secondary btn-user btn-block">Clear</button>
                  </form>

                  <hr>
                  <div class="text-center">
                    <a class="small" href="login.php">Already have an account? Login!</a>
                  </div>
                </div>
              </div>
              <!-- End Form -->
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

   <!-- Bootstrap core JavaScript-->
  <script src="../admin/templates/vendor/jquery/jquery.min.js"></script>
  <script src="../admin/templates/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../admin/templates/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../admin/templates/js/sb-admin-2.min.js"></script>
</body>
</html>
