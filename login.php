<?php
 require_once('include/function/spl_autoload_register.php');
$fetchrecordobj = new fetchrecord;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background: #f8f9fa;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .card {
      border-radius: 16px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
      overflow: hidden;
    }

    .brand-logo {
      width: 100px;
      margin-bottom: 1rem;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-primary {
      background-color: #2e7d32;
      border: none;
    }

    .btn-primary:hover {
      background-color: #1b5e20;
    }

    .btn-link {
      color: #0d47a1;
      text-decoration: none;
    }

    .btn-link:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card p-4">
          <div class="text-center">
            <!-- Replace this with your own PMKVY/brand image -->

            <h3 class="fw-bold text-dark">Let's Get Started</h3>
            <p class="text-muted">Sign in to continue to Dashbaord</p>

          </div>

          <form method="POST">
              <?php $fetchrecordobj ->adminlogin()?>
            <div class="mb-3">
              <label for="email" class="form-label">Username</label>
              <input type="text" class="form-control" id="email" name="username" required placeholder="Enter username">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required placeholder="Enter password">
            </div>

            <div class="d-grid mb-3">
              <button type="submit" class="btn text-white" name="logged" style="background:#D23C42">Login</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>