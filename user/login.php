<?php
require_once('include/function/spl_autoload_register.php');
$fetchrecordobj = new fetchrecord;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport"
    content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Login </title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(243deg, #006B66, #D23C42);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
      border-radius: 15px;
    }

    .brand-logo {
      width: 120px;
      margin-bottom: 1rem;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-primary {
      background-color: #1b5e20;
      border: none;
    }

    .btn-link {
      color: #0d47a1;
    }

    .btn-primary:hover {
      background-color: #2e7d32;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4 mt-5">
          <div class="text-center">
            <!-- Replace with PMKVY logo or any image -->
            <img src="../images/hand sheck.jpg" width="100" alt="">
            <h3 class="text-dark fw-bold">User Login</h3>

          </div>
          <form method="POST">
              <?php $fetchrecordobj ->userlogin()?>
            <div class="mb-3">
              <label for="email" class="form-label">Username</label>
              <input type="text" name="username" class="form-control" id="username" required placeholder="Enter username">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" class="form-control" id="password" required placeholder="Enter password">
            </div>
            <div class="d-grid gap-2">
              <button type="submit" name="logged" class="btn text-white" style="background:#D23C42;">Login</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>