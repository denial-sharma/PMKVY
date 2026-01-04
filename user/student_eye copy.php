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
    .dropdown-menu-end[data-bs-popper] {
        left: 0;
        right: 100 !important;
    }
</style>
<div class="container-fluid mb-5">
    <section class="section">
        <div class="section-body">
            <div class="text-center mb-3 mt-2">
                <h3>सामुदायिक कौशल विकास</h3>
            </div>
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center" style="background-color:#D23C42;">
                    <h6 class="mb-0 fw-bold"><i class="fa fa-user me-2"></i>Add New Student</h6>
                </div>

                <div class="card-body bg-light">
                    <form method="POST" id="studentForm" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-4 col-6">
                                <label class="form-label fw-semibold">Identification No.</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="student_ident"
                                    id="student_ident" placeholder="Identification Number" required>
                                <!-- <input type="text" name="student_token" id="student_token" value=""> -->
                                <!-- <input type="hidden" id="student_id" name="student_id" value=""> -->
                            </div>
                            
                            <div class="col-md-4 col-12">
                                <label class="form-label fw-semibold">Student Name</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="student_name"
                                    id="student_name" required placeholder="Enter Student Name">
                            </div>

                            <div class="col-md-4 col-6">
                                <label class="form-label fw-semibold">Contact Number</label>
                                <input type="text" class="form-control rounded-pill shadow-sm" name="contact_no"
                                    id="contact_no" placeholder="Contact Number">
                            </div>

                        </div>

                        <div class="row text-center mt-4">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <div class="col-lg-2 mb-4">
                                    <div class="card shadow-sm" style="border-color:#006B66;">
                                        <div class="card-header text-white" style="background:#006B66;">Upload Video and
                                            Image <?= $i ?>
                                            <label for="">Video is less than 10 Seconds.</label>
                                        </div>
                                        <div class="card-body">
                                            <input type="file" class="form-control" name="video_<?= $i ?>"
                                                id="video_<?= $i ?>" required>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-lg text-white shadow px-5"
                                style="background: linear-gradient(45deg,#D23C42); border: none;">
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
    // const maxSizeBytes = 10 * 1024 * 1024; // 7MB limit
    const uploadedVideos = new Set();
    const uploadedFileNames = {};

    for (let i = 1; i <= 4; i++) {
        $(`#video_${i}`).on('change', function () {
            const fileInput = this;
            const file = fileInput.files[0];
            if (!file) return;

            const videoData = new FormData();
            videoData.append(`video_${i}`, file);
            videoData.append('video_index', i);

            $.ajax({
                url: 'upload_video',
                type: 'POST',
                data: videoData,
                contentType: false,
                processData: false,
                success: function (res) {
                    Swal.close();
                    console.log('Upload response:', res); // for debugging

                    try {
                        const json = typeof res === 'object' ? res : JSON.parse(res);

                        if (json.success) {
                            uploadedVideos.add(i);
                            uploadedFileNames[`video_${i}`] = json.fileName;

                            Swal.fire({
                                icon: 'success',
                                title: `Video ${i} Uploaded`,
                                timer: 1000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: `Upload Failed (Video ${i})`,
                                text: json.message || 'Unknown server error.'
                            });
                            fileInput.value = '';
                        }
                    } catch (e) {
                        Swal.fire({
                            icon: 'error',
                            title: `Invalid Server Response (Video ${i})`,
                            text: 'The server did not return valid JSON.'
                        });
                        console.error('Parsing error:', e, 'Raw response:', res);
                        fileInput.value = '';
                    }
                },
                error: function (xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: `Upload Error (Video ${i})`,
                        text: error || 'Network/server error occurred.'
                    });
                    console.error(`AJAX error (Video ${i}):`, xhr.responseText);
                    fileInput.value = '';
                }
            });
        });
    }


    $('#studentForm').on('submit', function (e) {
        e.preventDefault();

        if (uploadedVideos.size !== 4) {
            Swal.fire({
                icon: 'warning',
                title: 'Upload All Videos',
                text: 'Upload all 4 videos before submitting.'
            });
            return;
        }

        const formData = new FormData(this);

        // Append uploaded filenames
        for (const [key, value] of Object.entries(uploadedFileNames)) {
            formData.append(key + '_file', value); // like video_1_file = abc.mp4
        }

        Swal.fire({
            title: 'Saving Form...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

 $.ajax({
    url: 'student_eye_process',   // ✅ Correct file
    type: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    dataType: "json",   // ✅ PHP returns JSON already

    beforeSend: function () {
        Swal.fire({
            title: 'Please Wait...',
            text: 'Saving student eye data...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    },

    success: function (json) {
        Swal.close();

        // SUCCESS RESPONSE
        if (json.success) {
            Swal.fire({
                icon: 'success',
                title: 'Student Added',
                text: json.message,
                timer: 2000,
                showConfirmButton: false
            });

            $('#studentForm')[0].reset();
            uploadedVideos.clear();
            Object.keys(uploadedFileNames).forEach(k => delete uploadedFileNames[k]);

        } else {
            // ERROR FROM PHP
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: json.message || 'Failed to save.'
            });
        }
    },

    error: function (xhr, status, error) {
        Swal.close();

        Swal.fire({
            icon: 'error',
            title: 'AJAX Error',
            text: 'Something went wrong: ' + (error || 'Unknown error')
        });

        console.error("RAW RESPONSE:", xhr.responseText);
    }
});

    });
</script>