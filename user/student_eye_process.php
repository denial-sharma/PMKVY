<?php
ob_start(); 
ob_clean(); 
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 0);

session_start();
include('../configration/dbconnection.php');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$user_id = $_SESSION['id'];

$student_ident   = $_POST['student_ident']  ?? '';
$student_name    = $_POST['student_name']   ?? '';
$student_contact = $_POST['contact_no']     ?? '';

$data1 = $_POST['video_1_file'] ?? NULL;
$data2 = $_POST['video_2_file'] ?? NULL;
$data3 = $_POST['video_3_file'] ?? NULL;
$data4 = $_POST['video_4_file'] ?? NULL;

$status = 'pending';

try {

    $get_user_id  = $conn->prepare("
        SELECT a.u_allow, COUNT(s.id) AS usercount
        FROM admin_user_login a
        LEFT JOIN student s ON s.user_id = a.id
        WHERE a.id = ?
    ");
    $get_user_id->execute([$user_id]);
    $row = $get_user_id->fetch();

    if ($row['usercount'] >= $row['u_allow']) {
        echo json_encode([
            'success' => false,
            'message' => 'Student limit reached! You cannot add more students.'
        ]);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO student 
        (user_id, student_ident, student_name, student_contact, status,
         data_1, data_2, data_3, data_4)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $user_id,
        $student_ident,
        $student_name,
        $student_contact,
        $status,
        $data1,
        $data2,
        $data3,
        $data4
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Student added successfully!',
        'id' => $conn->lastInsertId()
    ]);
    exit;

} catch (PDOException $e) {

    error_log("DB ERROR: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'A database error occurred. Please try again.'
    ]);
    exit;
}
