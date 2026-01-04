<?php
header("Content-Type: application/json");

// Database connection
include('configration/dbconnection.php');
// Read form data
$id             = $_POST['user_id'] ?? null;
$user_name   = $_POST['user_name'] ?? null;
$user_password= $_POST['user_password'] ?? null;
$v_till        = $_POST['v_till'] ?? null;
$u_allow  = $_POST['allow'] ?? null;

if (!$id) {
    echo json_encode(["status" => false, "message" => "ID is missing"]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE admin_user_login SET
        user_name = :user_name,
        user_password = :user_password,
        valid_date = :v_till,
        u_allow = :u_allow
    WHERE id = :id
");

$updated = $stmt->execute([
    ':user_name' => $user_name,
    ':user_password' => $user_password,
    ':v_till' => $v_till,
    ':u_allow' => $u_allow,
    ':id' => $id
]);

if ($updated) {
    echo json_encode(["status" => true, "message" => "User updated successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Update failed"]);
}
