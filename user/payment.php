<?php
session_start();

$userid = $_SESSION['id'];
$user_name = $_SESSION['username'];
if (isset($userid) && $userid != "") {
    // User is logged in
} else {
   header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - ₹500</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h3>Complete Your Payment</h3>
                        <p class="mb-0">Amount: <strong>₹500</strong></p>
                        <small class="text-white-50">Sub Admin: <?php echo htmlspecialchars($user_name); ?></small>
                    </div>
                    <div class="card-body">


                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">User ID (for payment)</label>
                            </div>

                            <!-- QR Code Section -->
                            <div class="text-center mb-4">
                                <img src="img/qr_img.png" alt="UPI QR Code" class="img-fluid border rounded" style="max-width: 200px;">
                                <div class="mt-2">
                                   
                                    <p class="text-muted small">Amount: ₹500 | User: <?php echo htmlspecialchars($user_name); ?></p>
                                    <p class="text-success"><i class="fas fa-qrcode"></i> Scan with UPI App (Google Pay, PhonePe, Paytm)</p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Payment Screenshot *</label>
                                <input type="file" class="form-control" name="screenshot" accept="image/*" required>
                                <input type="hidden" value="<?php echo $userid ?>" id="userid" name="userid">
                                <div class="form-text">Upload proof after payment (Max 5MB)</div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-upload"></i> Submit Payment Proof
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-submit form when User ID changes to generate QR
        document.addEventListener('DOMContentLoaded', function() {
            const userIdInput = document.querySelector('input[name="userid"]');
            const form = document.querySelector('form');

            userIdInput.addEventListener('blur', function() {
                if (this.value && this.value !== '113') {
                    form.submit();
                }
            });

            // File validation
            const fileInput = document.querySelector('input[type="file"]');
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        if (file.size > 5 * 1024 * 1024) {
                            alert('File size must be less than 5MB');
                            e.target.value = '';
                        } else if (!file.type.startsWith('image/')) {
                            alert('Please upload an image file');
                            e.target.value = '';
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>