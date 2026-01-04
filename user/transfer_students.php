<?php
include(__DIR__ . '/../configration/dbconnection.php');

header('Content-Type: application/json');

$response = [];

$user_name = trim($_POST['user_id']);
$student_ids = trim($_POST['student_ids']);

// No student selected
if (empty($student_ids)) {
    echo json_encode([
        "status" => "no_selection",
        "message" => "Please select at least one student."
    ]);
    exit;
}

// Check user exists
$get_user_id  = $conn->prepare('SELECT id FROM admin_user_login WHERE user_name = ?');
$get_user_id->execute([$user_name]);
$row = $get_user_id->fetch();

if (!$row) {
    echo json_encode([
        "status" => "user_not_found",
        "message" => "User does not exist!"
    ]);
    exit;
}

$user_id = $row['id'];

try {
    $ids = explode(',', $student_ids);
    $stmt = $conn->prepare("UPDATE student SET user_id = ? WHERE id = ?");

    foreach ($ids as $id) {
        $stmt->execute([$user_id, $id]);
    }

    echo json_encode([
        "status" => "success",
        "message" => "Students transferred successfully!"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
