<?php
header("Content-Type: application/json");

// Database connection
include('../configration/dbconnection.php');
// Read form data
$id             = $_POST['stu_id'] ?? null;
$batchid       = $_POST['batch_select'] ?? null;
$student_name   = $_POST['stu_name'] ?? null;
$student_contact= $_POST['stu_contact'] ?? null;
$address        = $_POST['address'] ?? null;
$student_ident  = $_POST['identification_no'] ?? null;

if (!$id) {
    echo json_encode(["status" => false, "message" => "ID is missing"]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE student SET batchid = :batchid,
        student_name = :student_name,
        student_contact = :student_contact,
        address = :address,
        student_ident = :student_ident
    WHERE id = :id
");

$updated = $stmt->execute([
    ':batchid' => $batchid,
    ':student_name' => $student_name,
    ':student_contact' => $student_contact,
    ':address' => $address,
    ':student_ident' => $student_ident,
    ':id' => $id
]);

if ($updated) {
    echo json_encode(["status" => true, "message" => "Student updated successfully"]);
} else {
    echo json_encode(["status" => false, "message" => "Update failed"]);
}
