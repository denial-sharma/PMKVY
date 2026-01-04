<?php include 'header.php' ?>
<style>
    @media (max-width: 991.98px) {
       .width-size{
        width: 80% !important;
       }
    }

     .width-size{
        width: 50%;
       }

        .dropdown-menu-end[data-bs-popper] {
        left: 0;
        right: 100 !important;
    }
</style>

<body class="bg-light">
    <div class="container mt-5 mb-4">
        <div class="card shadow width-size mx-auto">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Change Password</h5>
            </div>
            <div class="card-body">
                <form id="changePasswordForm">
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Update Password</button>
                </form>
                <div id="responseMsg" class="mt-3 text-center"></div>
            </div>
        </div>
    </div>
    <?php include 'fotter.php' ?>


    <script>
        document.getElementById('changePasswordForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const currentPassword = document.getElementById('current_password').value;
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const responseMsg = document.getElementById('responseMsg');

            if (newPassword !== confirmPassword) {
                responseMsg.innerHTML = `<div class="alert alert-danger">New passwords do not match.</div>`;
                return;
            }

            const formData = new FormData();
            formData.append('current_password', currentPassword);
            formData.append('new_password', newPassword);

            fetch('ajax_page/change_password', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        responseMsg.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                        document.getElementById('changePasswordForm').reset();
                    } else {
                        responseMsg.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    }
                })
                .catch(error => {
                    responseMsg.innerHTML = `<div class="alert alert-danger">Something went wrong!</div>`;
                    console.error(error);
                });
        });
    </script>