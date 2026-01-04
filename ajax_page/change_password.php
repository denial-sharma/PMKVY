<?php
include("../configration/dbconnection.php");
session_start();

if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminId = $_SESSION['id'];
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];

    $stmt = $conn->prepare("SELECT user_password FROM admin_user_login WHERE id = ?");
    $stmt->execute([$adminId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || $row['user_password'] !== $currentPassword) {
        echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect']);
        exit;
    }

    $update = $conn->prepare("UPDATE admin_user_login SET user_password = ? WHERE id = ?");
    $update->execute([$newPassword, $adminId]);

    echo json_encode(['status' => 'success', 'message' => 'Password updated successfully']);
}
?>