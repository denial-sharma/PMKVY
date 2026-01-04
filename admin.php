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
    exit();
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
<div class="container-fluid mb-4">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card card-danger" style="margin-top: 50px;">
                        <div class="card-header" style="background-color: #D23C42; border-radius: 5px;">
                            <h6 class="text-white"><i class="fas fa-user-plus"></i> Enter User</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php $userObj->user_insert_data(); ?>
                                <div class="container-fluid">
                                    <div class="row mb-2 align-items-center">

                                        <input type="hidden" name="id" id="user_id">

                                        <div class="col-md-2 mb-3"><label class="form-label mb-0">User Type</label></div>
                                        <div class="col-md-2 mb-3">
                                            <select class="form-select form-select-sm" name="user_type" id="user_type" required>
                                                <option value="" disabled selected>Select User Type</option>
                                                <option value="Admin">Admin</option>
                                                <option value="User">User</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2 mb-3"><label class="form-label mb-0">User Name</label></div>
                                        <div class="col-md-2 mb-3"><input type="text" class="form-control form-control-sm" name="user_name" id="user_name" required></div>

                                        <div class="col-md-2 mb-3"><label class="form-label mb-0">User Password</label></div>
                                        <div class="col-md-2 mb-3"><input type="text" class="form-control form-control-sm" name="user_password" id="user_password" required></div>

                                        <div class="col-md-2 mb-3"><label class="form-label mb-0">Valid Till</label></div>
                                        <div class="col-md-2 mb-3"><input type="date" class="form-control form-control-sm" name="v_till" id="v_till" required></div>

                                        <div class="col-md-2 mb-3"><label class="form-label mb-0">Allowed</label></div>
                                        <div class="col-md-2 mb-3"><input type="number" class="form-control form-control-sm" name="allow" id="allow" required></div>

                                        <div class="col-md-12 text-center mt-2">
                                            <button class="btn text-white" type="submit" name="submit" style="background-color:#D23C42;">Save</button>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    function edituser(id) {
        $.ajax({
            url: 'ajax_page/updatepage/edit_user',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(data) {
                if (data) {
                    $('#user_id').val(data.id);
                    $('#user_type').val(data.user_type);
                    $('#user_name').val(data.user_name);
                    $('#user_password').val(data.user_password);
                    $('#v_till').val(data.valid_date);
                    $('#allow').val(data.u_allow);
                    $('html, body').animate({ scrollTop: 0 }, 'fast');
                }
            }
        });
    }

    function deleteuser(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax_page/delete_pages/user_delete',
                    type: 'POST',
                    data: { id: id },
                    success: function() {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'User has been deleted.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        setTimeout(() => window.location.href = 'dashboard.php', 2000);
                    }
                });
            }
        });
    }
</script>

<?php include('fotter.php') ?>