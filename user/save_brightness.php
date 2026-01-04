<?php
include('../configration/dbconnection.php');
session_start();

$brightness = $_POST['brightness'];
$user_id = $_SESSION['id'];

$stmt = $conn->prepare("UPDATE `admin_user_login` SET `brightness_value` = ? WHERE `id` = ?");
$save = $stmt->execute([$brightness, $user_id]);

echo json_encode([
    "success" => $save,
    "message" => $save ? "Brightness saved!" : "Failed to save."
]);
