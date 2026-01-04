<?php include('head.php') ?>

<style>
     body {
            background-color: #24243e;
        }
    .navbar-custom {
        background: linear-gradient(to right, #0e0e23) !important;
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
            <h6 class="mt-2 me-2"><?php echo $_SESSION['username'] ?> ,</h6>
            <h6 class="mt-2 me-2">User Allow:-<?php echo $_SESSION['allow'] ?></h6>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="background-color: #949498;"></span>
        </button>

        <div class="collapse navbar-collapse p-2" id="navbarNav" style="justify-content: right;">
            <div class="p-2">
                <a href="dashboard.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> Dashboard
                </a>
            </div>
            <div class="p-2">
                <a href="mantra/driver.zip" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> Download Driver
                </a>
            </div>
            <div class="p-2">
                <a href="certificate.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> Certificate
                </a>
            </div>
           
            <!-- <div class="p-2">
                <a href="batch_master.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> Batch
                </a>
            </div> -->
            <!-- <div class="p-2">
                <a href="add_student.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> Add Student
                </a>
            </div> -->
            <div class="p-2">
                <a href="student_eye.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> Eye Attendance
                </a>
            </div>
            <div class="p-2">
                <a href="student_list.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> View Student
                </a>
            </div>
            <div class="p-2">
                <a href="student_eye_list.php" class="nav-link text-white mx-lg-2 fw-semibold">
                    <i class="bi bi-house-fill me-1"></i> View Student
                </a>
            </div>
            <div class="text-end">
                <a href="../index.php" class="btn btn-danger ms-lg-3 mt-2 mt-lg-0">Logout</a>
            </div>

        </div>
    </nav>

    <!-- Bootstrap Bundle JS -->