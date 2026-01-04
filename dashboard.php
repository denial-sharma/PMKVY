<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();

$userid = $_SESSION['id'];
if (isset($userid) && $userid != "") {
    require_once('include/function/spl_autoload_register.php');
    $fetchrecordobj = new fetchrecord;
    $userObj = new user_insert;
} else {
    header('Location: index.php');
    // exit;
}


?>
<?php include("header.php") ?>
<?php include("loader.php") ?>

<style>
    .dashboard-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
    }

    .progress {
        height: 8px;
    }

    .navbar-custom {
        background: linear-gradient(to right, #006B66) !important;
    }

    .dropdown-menu-end[data-bs-popper] {
        left: 0;
        right: 100 !important;
    }
</style>
<div class="container-fluid mb-5">
    <section class="section">
        <div class="section-body">
            <div class="text-center mb-3 mt-4">
                <h3>सामुदायिक कौशल विकास</h3>
            </div>

            <div class="container mt-4">
                <h5 class="fw-bold">Welcome Admin</h5>
                <hr class="mt-1 mb-4" style="border-top: 2px solid #ff5f2e; width: 100%;">

                <div class="row g-4">
                    <!-- Total Students -->
                    <div class="col-12 col-md-6">
                        <div class="dashboard-card">
                            <h6 class="text-muted">Total User</h6>
                            <h4 id="totalStudentsText" class="text-danger fw-bold">0</h4>
                            <div class="progress">
                                <div id="totalStudentsBar" class="progress-bar bg-danger" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Students Added Today -->
                    <div class="col-12 col-md-6">
                        <div class="dashboard-card">
                            <h6 class="text-muted">User Added Today</h6>
                            <h4 id="todayStudentsText" class="text-danger fw-bold">0</h4>
                            <div class="progress">
                                <div id="todayStudentsBar" class="progress-bar bg-secondary" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>
<?php include 'fotter.php' ?>



<script>
    function loadStudentData() {
        $.ajax({
            url: 'get_user_data',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                // Total Students
                $("#totalStudentsText").text(data.total.count + " / " + data.total.target);
                $("#totalStudentsBar").css("width", data.total.percent + "%");

                // Students Added Today
                $("#todayStudentsText").text(data.today.count);
                $("#todayStudentsBar").css("width", data.today.percent + "%");
            }
        });
    }

    // Load initially
    loadStudentData();

    // Optionally refresh every minute
    setInterval(loadStudentData, 60000);
</script>