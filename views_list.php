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

    header('Location: index.php'); //redirect URL
}
?>
<?php include("header.php") ?>
<?php include("loader.php") ?>

<style>
    .box-shadow {
        box-shadow: 2px 2px 5px;
    }

    @media (max-width: 768px) {


        .font-size {
            font-size: 12px;
        }
    }

    @media screen and (max-width: 767px) {
        div.dt-container div.dt-layout-row:not(.dt-layout-table) {
            display: flex !important;
        }
    }

    .dropdown-menu-end[data-bs-popper] {
        left: 0;
        right: 100 !important;
    }
</style>


<div class="container-fluid ">
    <section class="section">
        <div class="section-body">
            <div class="row mt-3">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card card-primary">
                        <div class="card-header" style="background: #D23C42; border-radius: 5px;">
                            <h6 class="text-white"><i class="fas fa-users "></i> User List</h6>
                        </div>
                        <div class="card-body ">
                            <div class="table-responsive font-size">
                                <table class="table" id="mytable">
                                    <thead>
                                        <tr class="text-white" style="background-color: #006B66;">
                                            <th class="text-center">S.No</th>
                                            <th class="text-center">User Type</th>
                                            <th class="text-center">User Name</th>
                                            <th class="text-center">Password</th>
                                            <th class="text-center">Valid Till</th>
                                            <th class="text-center">Used</th>
                                            <th class="text-center">Allowed</th>
                                            <th class="text-center">Allow Delete</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $fetchrecordobj->getuserlist()
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

    </section>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">User Update List</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form method="POST" id="studentdt">
                        <div class="container-fluid">
                            <div class="row mb-2 align-items-center">

                                <input type="hidden" name="user_id" id="user_id">

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">User Name</label></div>
                                <div class="col-md-4 mb-3"><input type="text" class="form-control form-control-sm"
                                        name="user_name" id="user_name" required></div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">User Password</label></div>
                                <div class="col-md-4 mb-3"><input type="text" class="form-control form-control-sm"
                                        name="user_password" id="user_password" required></div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Valid Till</label></div>
                                <div class="col-md-4 mb-3"><input type="date" class="form-control form-control-sm"
                                        name="v_till" id="v_till" required></div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Allowed</label></div>
                                <div class="col-md-4 mb-3"><input type="number" class="form-control form-control-sm"
                                        name="allow" id="allow" required></div>

                                <div class="col-md-12 text-center mt-2">
                                    <button class="btn btn-success" type="submit" name="submit">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include('fotter.php') ?>
<script>
    new DataTable('#mytable');
</script>

<script>
    $("#studentdt").on("submit", function(e) {
        e.preventDefault();

        $.ajax({
            url: "user_update",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",

            success: function(response) {
                Swal.fire({
                    title: 'Updated!',
                    text: response.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: true
                });
                setTimeout(function() {
                    window.location.href = 'views_list';
                }, 2000);
            },

            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while updating the student.',
                    icon: 'error',
                    showConfirmButton: true
                });
            }
        });
    });


    function edituser(id, username, password, valid_date, allow) {
        $('#user_id').val(id);
        $('#user_name').val(username);
        $('#user_password').val(password);
        $('#v_till').val(valid_date);
        $('#allow').val(allow);
        $('html, body').animate({
            scrollTop: 0
        }, 'fast'); // scroll to form
    }

    function senddeletebutton(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "Delete Button Allow this User",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Allow it!',
            cancelButtonText: 'No, Deny it'
        }).then((result) => {
            if (result.isConfirmed) {
                // ✅ Allow Action
                $.ajax({
                    url: 'ajax_page/delete_pages/allow_delete',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function() {
                        Swal.fire({
                            title: 'Success',
                            text: 'Delete Button Allowed',
                            icon: 'success',
                            timer: 1000,
                            showConfirmButton: true
                        });
                        setTimeout(() => {
                            window.location.href = 'views_list';
                        }, 1000);
                    }
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                // ❌ Deny Action
                $.ajax({
                    url: 'ajax_page/delete_pages/deny_delete',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function() {
                        Swal.fire({
                            title: 'Denied',
                            text: 'Delete Button Denied for this User',
                            icon: 'info',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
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
                    data: {
                        id: id
                    },
                    success: function(data) {
                        // You can check "data" if needed
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'User has been deleted.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Redirect after short delay
                        setTimeout(function() {
                            window.location.href = 'views_list';
                        }, 2000);
                    }
                });
            }
        });
    }
</script>