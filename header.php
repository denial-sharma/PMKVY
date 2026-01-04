<?php include('head.php') ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background-color: #f4f6f9;
  }

  .navbar-custom {
    background: black !important;
  }

  .nav-link,
  .navbar-brand {
    color: #fff !important;
  }

  .dropdown-menu {
    border-radius: 0.5rem;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .dropdown-item:hover {
    background-color: #f8f9fa;
  }

  .user-img-radious-style {
    border-radius: 50%;
  }

  @media (max-width: 991.98px) {
    .navbar-brand {
      position: relative !important;
      left: auto !important;
      transform: none !important;
    }
  }
</style>


<body>



  <nav class="navbar navbar-expand-lg navbar-custom px-3">
    <a class="navbar-brand fw-bold text-white d-flex " href="#">
      <h6 class="mt-2 me-2">Admin</h6>

    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse p-2" id="navbarNav">
      <div class="ms-auto d-flex flex-column flex-lg-row align-items-start align-items-lg-center p-2">
        <a href="dashboard.php" class="nav-link text-white mx-lg-2 fw-semibold">
          <i class="bi bi-house-fill me-1"></i> Dashboard
        </a>
      </div>
      <div class="ms-auto d-flex flex-column flex-lg-row align-items-start align-items-lg-center p-2">
        <a href="certificate.php" class="nav-link text-white mx-lg-2 fw-semibold">
          <i class="bi bi-house-fill me-1"></i> Student Certificate
        </a>
      </div>
      <div class="ms-auto d-flex flex-column flex-lg-row align-items-start align-items-lg-center p-2">
        <a href="trainer_certificate.php" class="nav-link text-white mx-lg-2 fw-semibold">
          <i class="bi bi-house-fill me-1"></i> Trainer Certificate
        </a>
      </div>
      <div class="dropdown p-2">
        <a class="nav-link text-white mx-lg-2 dropdown-toggle fw-semibold" href="#" id="studentDropdown" role="button"
          data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-people-fill me-1"></i> User
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="studentDropdown">
          <li><a class="dropdown-item" href="admin.php">Add Admin User</a></li>
          <li><a class="dropdown-item" href="views_list.php">View User</a></li>
        </ul>
      </div>
      <div class="dropdown p-2">
        <a class="nav-link text-white dropdown-toggle fw-semibold" href="#" id="studentDropdown" role="button"
          data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-fill me-1"></i> Profile
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="studentDropdown">
          <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
          <li><a class="dropdown-item" href="index.php">Logout</a></li>
        </ul>
      </div>

    </div>
  </nav>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script> -->