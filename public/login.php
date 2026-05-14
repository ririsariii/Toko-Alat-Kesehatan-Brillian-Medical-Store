<?php 
include_once '../config/db.php';
if (isset($_GET['error'])): ?>
  <div class="alert alert-danger">
    <?php if ($_GET['error'] === 'password') echo "Password salah!"; ?>
  </div>
<?php endif; 
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login - Toko Kesehatan</title>

  <!-- Custom fonts for this template-->
  <link href="../admin/templates/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,700" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../admin/templates/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <img src="../assets/img/logo_brillian.png" alt="Logo Toko" class="img-fluid" style="max-height: 600px;">
            </div>
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Login - Brillian Medical Store</h1>
                  </div>
                  <form class="user" method="POST" action="proses_login.php">
                    <div class="form-group">
                      <input type="text" name="username" class="form-control form-control-user"
                        placeholder="Username" required>
                    </div>
                    <div class="form-group">
                      <input type="password" name="password" class="form-control form-control-user"
                        placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary btn-user btn-block">
                      Login
                    </button>
                  </form>
                  <hr>
                  <div class="text-center">
                    <a class="small" href="register.php">Don't have an account? Register now!</a>
                  </div>
                </div>
              </div>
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
