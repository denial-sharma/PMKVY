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
    header('Location: ../index.php');
    // exit;
}
?>

<?php include("header.php") ?>
<?php include("loader.php") ?>

<style>
    .dropdown-menu-end[data-bs-popper] {
        left: 0;
        right: 100 !important;
    }
</style>
<div class="container" >
    <section class="section">
        <div class="section-body">
           
            <div class="card shadow-lg border-0 mt-4" >
                <div class="card-header text-white text-center" style="background-color:#0e0e23;">
                    <h6 class="mb-0 fw-bold"><i class="fa fa-user me-2"></i>Add Student</h6>
                </div>

                <div class="card-body" style="background-color:#0e0e23;">
                    <form method="POST" id="studentForm" >
                        <div class="row mb-3 text-white">
                            <div class="col-md-4 col-6">
                                <label class="form-label fw-semibold">Choose Batch</label>
                                <select class="form-control rounded-pill shadow-sm" name="batch_id" id="batch_id" required>
                                    <option value="">Select Batch</option>
                                    <?php echo $fetchrecordobj->getbatch();?>
                                </select>
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="form-label fw-semibold">Identification No.</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="student_ident"
                                    id="student_ident" placeholder="Identification Number" required>
                            </div>

                            <div class="col-md-4 col-12">
                                <label class="form-label fw-semibold">Student Name</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="student_name"
                                    id="student_name" required placeholder="Enter Student Name">
                            </div>

                            <div class="col-md-6 col-6">
                                <label class="form-label fw-semibold">Contact Number</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="contact_no"
                                    id="contact_no" placeholder="Contact Number">
                            </div>

                            <div class="col-md-6 col-6">
                                <label class="form-label fw-semibold">Postal Address</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="postal_address"
                                    id="postal_address" placeholder="Postal Address">
                            </div>

                        </div>

                        <div class="col-sm-12 mt-2">
                            <div class="form-group">
                                <table class="table-bordered table" style="background-color: #24243e;">
                                    <tr>
                                        <td align="center" class="thumbimg text-white">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Image 1</label>
                                                <input class="form-control" type="hidden" id="pic1" name="pic1">
                                                <br>
                                                <img src="img/thumb.jpg" id="im1" style="width:100px" alt="">
                                                <img src="img/tick.png" style="display:none;width:100px" id="cim1" name="cim1" alt="">
                                                <span id="q1"></span>
                                            </div>
                                        </td>
                                        <td align="center" class="thumbimg text-white">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Image 2</label>
                                                <input class="form-control" name="pic2" type="hidden" id="pic2">
                                                <br>
                                                <img src="img/thumb.jpg" id="im2" style="width:100px" alt="">
                                                <img src="img/tick.png" style="display:none;width:100px" id="cim2" name="cim2" alt="">
                                                <span id="q2"></span>
                                            </div>
                                        </td>
                                        <td align="center" class="thumbimg text-white">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Image 3</label>
                                                <br>
                                                <input class="form-control" name="pic3" type="hidden" id="pic3">
                                                <img src="img/thumb.jpg" id="im3" style="width:100px" alt="">
                                                <img src="img/tick.png" style="display:none;width:100px;" id="cim3" name="cim3" alt="">
                                                <span id="q3"></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center"><button type="button" onclick="Capture('1')" class="btn btn-sm btn-success capture1">Capture</button></td>
                                        <td align="center"><button type="button" onclick="Capture('2')" class="btn btn-sm btn-success capture2">Capture</button></td>
                                        <td align="center"><button type="button" onclick="Capture('3')" class="btn btn-sm btn-success capture3">Capture</button></td>
                                    </tr>
                                    <tr>
                                        <td align="center">Finger1</td>
                                        <td align="center">Finger2</td>
                                        <td align="center">Finger3</td>
                                    </tr>
                                    <tr>
                                        <td align="center" class="thumbimg text-white">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Image 4</label>
                                                <br>
                                                <input class="form-control" name="pic4" type="hidden" id="pic4">
                                                <img src="img/thumb.jpg" id="im4" style="width:100px" alt="">
                                                <img src="img/tick.png" style="display:none;width:100px" id="cim4" name="cim4" alt="">
                                                <span id="q4"></span>
                                            </div>
                                        </td>
                                        <td align="center" class="thumbimg text-white">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Image 5</label>
                                                <br>
                                                <input class="form-control" name="pic5" type="hidden" id="pic5">
                                                <img src="img/thumb.jpg" id="im5" style="width:100px" alt="">
                                                <img src="img/tick.png" style="display:none;width:100px" id="cim5" name="cim5" alt="">
                                                <span id="q5"></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center"><button type="button" onclick="Capture('4')" class="btn btn-sm btn-success capture4">Capture</button></td>
                                        <td align="center"><button type="button" onclick="Capture('5')" class="btn btn-sm btn-success capture5">Capture</button></td>
                                    </tr>
                                    <tr>
                                        <td align="center">Finger4</td>
                                        <td align="center">Finger5</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary text-white shadow">
                                <i class="fa fa-save me-2"></i>Save Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include 'fotter.php' ?>

<script>
    $('#studentForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        // 🔥 SHOW LOADER BEFORE AJAX
        Swal.fire({
            title: 'Please Wait...',
            text: 'Saving student data',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'student_process',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",

            success: function(json) {
                Swal.close(); // ❌ CLOSE LOADER

                if (json.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Student Added',
                        text: json.message,
                        timer: 2000,
                        showConfirmButton: true
                    });
                    setTimeout(function() {
                    window.location.href = 'student_list';
                }, 2000);

                    //$('#studentForm')[0].reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: json.message || 'Failed to save.',
                        timer: 2000,
                        showConfirmButton: true
                    });
                }
            },

            error: function(xhr, status, error) {
                Swal.close(); // ❌ CLOSE LOADER

                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error',
                    text: error,
                    timer: 2000,
                    showConfirmButton: true
                });

                console.log(xhr.responseText);
            }
        });
    });
</script>

<input type="hidden" id="HTTP_SERVER" value="https://1ssps.in/m-admin/" />