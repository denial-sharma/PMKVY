<?php
//error_reporting(0);
//ini_set('display_errors', 0);
session_start();

$userid = $_SESSION['id'];
if (isset($userid) && $userid != "") {
    require_once('include/function/spl_autoload_register.php');
    $fetchrecordobj = new fetchrecord;
} else {
header('Location: ../index.php');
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
<div class="container mb-5">
    <section class="section">
        <div class="section-body">
            <div class="text-center text-white mb-3 mt-2">
                <h3>Batch</h3>
            </div>
            <div class="card shadow-lg border-0">
                <div class="card-header text-white" style="background-color:#0e0e23;">
                    <h6 class="mb-0 fw-bold"><i class="fa fa-user me-2"></i>Add New Batch</h6>
                </div>
                <div class="card-body" style="background-color:#0e0e23;">
                    <div class="p-2 rounded shadow-sm border">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="batch_name" class="form-label fw-bold text-white">Batch Name</label>
                                <input type="text" class="form-control" id="batch_name"
                                    name="batch_name" placeholder="Enter Batch Name" required>
                                <input type="hidden" id="batch_id" name="batch_id">
                            </div>
                            
                            <div class="col-md-4 mt-4">
                                <button type="button" onclick="addbatch()" class="btn btn-primary text-white">
                                    Add Batch
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card mt-2 shadow-lg border-0">
                 <div class="card-header text-white" style="background-color:#0e0e23;">
                    <h6 class="mb-0 fw-bold"><i class="fa fa-user me-2"></i>Batch List</h6>
                </div>
                <div class="card-body " style="background-color: #0e0e23;">
                    <div class="table-responsive font-size text-white">
                        <table class="table table-bordered" id="mytable">
                            <thead class="">
                                <tr>
                                    <th class="text-white">#</th>
                                    <th class="text-white">Batch Name</th>
                                    <th class="text-white">Student Count</th>
                                    <th class="text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-white">
                                <?php echo $fetchrecordobj->getbatchlist(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    function addbatch() {
        var batchid = $('#batch_id').val();
        var batch_name = $('#batch_name').val();
        if (batch_name == '') {
            alert('Please enter batch name');
            return false;
        }

        Swal.fire({
            title: 'Please Wait...',
            text: 'Saving batch data',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'batch_process',
            type: 'POST',
            data: {
                batchid: batchid,
                batch_name: batch_name
            },
            dataType: "json",

            success: function(json) {
                Swal.close();

                if (json.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: json.message,
                    }).then(() => {
                        location.reload(); // Reload only after success
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Warning',
                        text: json.message || 'Failed to save batch.',
                    }).then(() => {
                        location.reload(); // Reload only after success
                    });
                }
            },

            error: function(xhr, status, error) {
                Swal.close();

                Swal.fire({
                    icon: 'error',
                    title: 'AJAX Error',
                    text: error,
                });

               // console.log(xhr.responseText);
            }
        });
    }

  function editbatch(id, name, value) {
    $('#batch_id').val(id);
    $('#batch_name').val(name)
    }
</script>
<?php include 'fotter.php' ?>



<input type="hidden" id="HTTP_SERVER" value="https://1ssps.in/m-admin/" />