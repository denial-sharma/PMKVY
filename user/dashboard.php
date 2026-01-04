<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();

$userid = $_SESSION['id'];
if (isset($userid) && $userid != "") {
    require_once('include/function/spl_autoload_register.php');
    $fetchrecordobj = new fetchrecord;
} else {
 header('Location: ../index');
    // exit;
}


?>
<?php include("header.php") ?>
<?php include("loader.php") ?>

<style>
    html,
    body {
        height: 100%;
        margin: 0;
    }

    .wrapper {
        min-height: 100%;
        flex-direction: column;
    }

    .content {
        flex: 1;
    }

    .footer {
        text-align: center;
        padding: 10px 0;
        background: #0B0D21;
        color: white;
    }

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
<div class="wrapper">

    <div class="container mt-4">

        <h5 class="fw-bold text-warning">Welcome <?php echo $_SESSION['username'] ?></h5>
        <hr class="mt-1 mb-4" style="border-top: 2px solid #ff5f2e; width: 100%;">

        <div class="row">
            <!-- Total Students -->
            <div class="col-12 col-md-4 mt-1">
                <div class="dashboard-card bg-danger">
                    <h6 class="text-white">Your Students</h6>
                    <button id="totalStudentsText" class="fw-bold btn bg-secondary text-white">0 / 0</button>
                    <div class="progress mt-1">
                        <div id="totalStudentsBar" class="progress-bar bg-info" style="width: 0%;"></div>
                    </div>
                </div>
            </div>

            <!-- Total Batch -->
            <div class="col-12 col-md-4 mt-1">
                <div class="dashboard-card bg-secondary">
                    <h6 class="text-white">Total Batches</h6>
                    <button id="totalBatchText" class="btn bg-danger text-white fw-bold">0</button>
                </div>
            </div>

            <!-- Students Added Today -->
            <div class="col-12 col-md-4 mt-1">
                <div class="dashboard-card bg-primary">
                    <h6 class="text-white">Students Added Today</h6>
                    <button id="todayStudentsText" class="btn bg-warning text-white fw-bold">0</button>
                </div>
            </div>

            <!-- Add Batch -->
            <div class="col-12 col-md-4 mt-2">
                <div class="dashboard-card bg-info">
                    <h6 class="text-white">Add Batch</h6>
                    <a href="batch_master" class="btn bg-dark text-white fw-bold">Add Batch</a>
                </div>
            </div>

            <!-- Add Student -->
            <div class="col-12 col-md-4 mt-2">
                <div class="dashboard-card bg-info">
                    <h6 class="text-white">Add Student</h6>
                    <a href="add_student" class="btn bg-dark text-white fw-bold">Add Student</a>
                </div>
            </div>

            <!-- View Student -->
            <div class="col-12 col-md-4 mt-2">
                <div class="dashboard-card bg-info">
                    <h6 class="text-white">View Student</h6>
                    <a href="student_list" class="btn bg-dark text-white fw-bold">View Student</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="footer">
    <div class="text-center" style="background-color:#0e0e23">
        <h6 class="text-white">Desgin & Developed By : <a href="https://microcmd.com/" target="_blank"
                class="text-white text-decoration-none">Microcmd</a></h6>
    </div>
</div>
</body>
<script>
    function loadStudentData() {
        $.ajax({
            url: 'get_student_stats',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                // Total Students
                console.log(data);

                $("#totalStudentsText").html(data.total.count + " / " + data.total.target);
                $("#totalStudentsBar").css("width", data.total.percent + "%");
                $("#totalBatchText").text(data.total.batches);

                // Students Added Today
                $("#todayStudentsText").text(data.today.count);

                 // Show SweetAlert when limit reached
            let today = new Date().toISOString().split('T')[0];

            if (parseInt(data.total.count) >= parseInt(data.total.target) || today === data.total.valid_date ) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Access Restricted',
                    text: 'Limit exceeded or access expired. Please contact admin.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '../index';
                });
            }

            }
        });
    }

    // Load initially
    loadStudentData();

    // Optionally refresh every minute
    setInterval(loadStudentData, 60000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</html>