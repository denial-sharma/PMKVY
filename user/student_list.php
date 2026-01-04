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


include("header.php");
include '../configration/dbconnection.php';
?>
<style>
    table.dataTable>tbody>tr>td {
        padding: 0px 0px;
    }

    .slider {
        display: block;
        vertical-align: middle;
        position: relative;
    }

    .media-card {
        width: 160px;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dee2e6;
        transition: transform 0.2s;
    }

    .media-card:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .dropdown-menu-end[data-bs-popper] {
        left: 0;
        right: 100 !important;
    }

    @media screen and (max-width: 767px) {
        div.dt-container div.dt-layout-row:not(.dt-layout-table) {
            display: flex !important;
        }
    }

    @media (max-width: 768px) {


        .font-size {
            font-size: 12px;
        }
    }


    .fingerview {
        background: #000;
        --value: 100%;
        transform: scaleX(-1);
        filter: contrast(130%) brightness(200%);
    }

    .fingerview.white-background {
        background: rgb(255, 255, 255);
        filter: invert(0);
    }

    .fingerview {
        background: rgb(0, 0, 0);
        transform: scaleX(-1);
        filter: invert(100);
    }

    .imgview {
        background: #000;
        --value: 100%;
        transform: scaleX(-1);
        filter: invert(100);
    }

    .slider {
        display: block;
        vertical-align: middle;
        position: relative;
    }
    
</style>
<div class="container-fluid mt-1">
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">User Update List</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" id="updateForm">
                        <div class="container-fluid">
                            <div class="row mb-2 align-items-center">
                                <input type="hidden" name="stu_id" id="stu_id">

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Choose Batch</label></div>
                                <div class="col-md-10 mb-3">
                                    <select name="batch_select" id="batch_select" class="form-control">
                                        <?php echo $fetchrecordobj->getbatch(); ?>
                                    </select>
                                </div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Student Name</label></div>
                                <div class="col-md-4 mb-3"><input type="text" class="form-control form-control-sm"
                                        name="stu_name" id="stu_name" placeholder="Enter student name"></div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Contact No</label></div>
                                <div class="col-md-4 mb-3"><input type="text" class="form-control form-control-sm"
                                        name="stu_contact" id="stu_contact" placeholder="Enter contact number"></div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Address</label></div>
                                <div class="col-md-4 mb-3"><input type="text" class="form-control form-control-sm"
                                        name="address" id="address" placeholder="Enter address"></div>

                                <div class="col-md-2 mb-3"><label class="form-label mb-0">Identification No</label></div>
                                <div class="col-md-4 mb-3"><input type="text" class="form-control form-control-sm"
                                        name="identification_no" id="identification_no" placeholder="Enter identification number"></div>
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

    <section class="section">
        <div class="section-body ">
            <div class="card">
                <div class="card-body " style="background-color: #0e0e23;">

                    <br>
                    <div class="row">
                        <div class="col-6 col-md-10">
                            <label for="" class="text-white">Batch</label>
                            <select name="choosebatch" id="choosebatch" class="form-select mt-2">
                                <option value="">Select Batch</option>
                                <?php echo $fetchrecordobj->getbatch(); ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <br>
                            <button class="btn btn-info mt-2" onclick="getdata()">Get Student</button>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <label for="backgroundSelector" class="text-white">Select Background Color: </label>
                            <select id="backgroundSelector" onchange="changeBackground()">
                                <option value="black">Black</option>
                                <option value="white">White</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mt-2">
                            <input type="text" placeholder="Search Here" id="searchInput" class="form-control"
                                onkeyup="searchTable()" />
                        </div>
                    </div>
         
                    <div class="table-responsive font-size text-white">
                        <table class=" table-bordered mt-4" id="studentdatatable" style="padding: 0px;width:100%;">
                            <thead class="">
                                <tr>
                                    <th class="text-white">ID</th>
                                    <th class="text-white">Batch</th>
                                    <th class="text-white">Student Details</th>
                                    <th class="text-white">Finger 1</th>
                                    <th class="text-white">Finger 2</th>
                                    <th class="text-white">Finger 3</th>
                                    <th class="text-white">Finger 4</th>
                                    <th class="text-white">Finger 5</th>
                                    <th class="text-white">Added On</th>
                                    <th class="text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-white" id="studentdata">
                            </tbody>

                        </table>
                    </div>

                    <!-- Transfer Section -->
                    <div class="tran p-4 mt-4 rounded shadow-sm border">
                        <form method="POST" id="transferForm">
                            <div class="row align-items-center">

                                <div class="col-md-4">
                                    <label for="useridtrnasfer" class="form-label fw-bold text-white">Transfer Selected Rows
                                        To:</label>
                                    <input type="text" class="form-control" id="useridtrnasfer"
                                        name="useridtrnasfer" placeholder="Enter User Id to Transfer">
                                    <input type="hidden" id="selectedCheckStudent" name="selectedCheckStudent">
                                </div>
                                <div class="col-md-8 mt-4">
                                    <button type="submit" name="submit" class="btn btn-primary text-white">
                                        Transfer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    //new DataTable('#mytable');

function searchTable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let table = document.getElementById("studentdatatable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {  // start from 1 to skip table header
        let cells = rows[i].getElementsByTagName("td");
        let match = false;

        for (let j = 0; j < cells.length; j++) {
            let text = cells[j].innerText.toLowerCase();
            if (text.includes(input)) {
                match = true;
                break;
            }
        }

        rows[i].style.display = match ? "" : "none";
    }
}


    function loadPage(page) {
        $.post("fetch_student", {
            page: page
        }, function(data) {
            $("#studentdata").html(data);
        });
    }

    $(document).ready(function() {
        loadPage(1); // Load first page
    });

    function getdata() {
        var batch_id = document.getElementById('choosebatch').value;
        $.ajax({
            url: 'fetch_student_by_batch',
            type: 'POST',
            data: {
                batch_id: batch_id
            },
            success: function(response) {
                console.log("Received:", response);
                $('#studentdata').html(response);
            }
        });
    }

    // function changeValue(step) {
    //     const input = document.getElementById('brightnessInput');
    //     let value = parseInt(input.value) || 1;

    //     value += step;

    //     if (value < 1) value = 1;
    //     if (value > 1000) value = 1000;

    //     input.value = value;

    //     adjustBrightness(input); // apply brightness change
    // }

    function adjustBrightness(slider) {
        var brightnessValue = slider.value; // Get the brightness value from the slider
        var img = slider.previousElementSibling; // Get the image element
        img.style.filter = 'brightness(' + brightnessValue + '%)'; // Apply the brightness filter
    }

    // function saveBrightnessDB() {
    //     const value = document.getElementById('brightnessInput').value;

    //     $.ajax({
    //         url: "save_brightness",
    //         type: "POST",
    //         data: {
    //             brightness: value
    //         }, // add user id
    //         dataType: "json",
    //         success: function(response) {
    //             if (response.success) {
    //                 Swal.fire({
    //                     icon: "success",
    //                     title: "Saved!",
    //                     text: "Brightness saved in database.",
    //                     timer: 1500,
    //                     showConfirmButton: false
    //                 });
    //             } else {
    //                 Swal.fire("Error", response.message, "error");
    //             }
    //         },
    //         error: function(xhr) {
    //             console.log(xhr.responseText);
    //             Swal.fire("AJAX Error", "Unable to save brightness", "error");
    //         }
    //     });
    // }



    function changeBackground() {
        var select = document.getElementById('backgroundSelector');
        var value = select.value;
        var images = document.querySelectorAll('.fingerview');

        images.forEach(function(img) {
            if (value === 'white') {
                img.classList.add('white-background');
            } else {
                img.classList.remove('white-background');
            }
        });
    }

    $(document).on('change', '.std_select', function() {
        let selected = [];
        $('.std_select:checked').each(function() {
            selected.push($(this).val());
        });
        $('#selectedCheckStudent').val(selected.join(','));
    });

    $('#transferForm').submit(function(e) {
        e.preventDefault();
        const userId = $('#useridtrnasfer').val();
        const studentIds = $('#selectedCheckStudent').val();

        if (!userId || !studentIds) {
            alert("Please enter user ID and select at least one student.");
            return;
        }
        // console.log(userId, studentIds);
        // return;
        $.ajax({
            url: 'transfer_students',
            type: 'POST',
            data: {
                user_id: userId,
                student_ids: studentIds
            },
            success: function(response) {

                // Based on status returned by PHP
                if (response.status === "no_selection") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Record Selected',
                        text: response.message
                    });
                } else if (response.status === "user_not_found") {
                    Swal.fire({
                        icon: 'error',
                        title: 'User Not Found',
                        text: response.message
                    });
                } else if (response.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message
                    }).then(() => {
                        location.reload();
                    });
                } else if (response.status === "error") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }

            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong!'
                });
            }
        });

    });

    $("#updateForm").on("submit", function(e) {
        e.preventDefault();

        $.ajax({
            url: "student_update_api",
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
                    window.location.href = 'student_list';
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

    function editStudent(id) {
        
        $.ajax({
            url: 'editstudent',
            type: 'POST',
            data: {
                id: id
            },
            success: function(data) {
                // console.log(data);
                var student = JSON.parse(data);
                $('#stu_id').val(student.id);
                $('#stu_name').val(student.student_name);
                $('#stu_contact').val(student.student_contact);
                $('#address').val(student.address);
                $('#identification_no').val(student.student_ident);
            }
        });
    }

    function detelestudent(id) {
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
                    url: 'delete_student',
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
                            window.location.href = 'student_list';
                        }, 2000);
                    }
                });
            }
        });
    }
</script>

<?php include 'fotter.php'; ?>