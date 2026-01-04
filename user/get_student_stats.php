<?php
include '../configration/dbconnection.php'; // should create $conn (PDO connection)
session_start();
// Target total students
$user_id = $_SESSION['id'];
$u_allow = $conn->query("SELECT u_allow, valid_date from admin_user_login where id = $user_id");
$total_u_allow = $u_allow->fetch(PDO::FETCH_ASSOC);
$total_user_allow = $total_u_allow['u_allow'] ?? 0;
$valid_date = $total_u_allow['valid_date'];

$target_students = $total_user_allow;

try {
    // Query: Total students
    $stmt = $conn->query("SELECT 
    COUNT(*) AS total_students,
    (SELECT COUNT(id) FROM batch_master WHERE userid = $user_id) AS total_batches
FROM student 
WHERE user_id = $user_id");
    $totalRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalStudents = $totalRow['total_students'] ?? 0;
    $totalBatches = $totalRow['total_batches'] ?? 0;

    // Query: Students added today
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT COUNT(*) as today FROM student WHERE user_id = $user_id AND DATE(created_at) = :today");
    $stmt->execute([':today' => $today]);
    $todayRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $todayStudents = $todayRow['today'] ?? 0;

    // Calculate percentages
    $totalPercent = $target_students > 0 ? round(($totalStudents / $target_students) * 100) : 0;
    $todayPercent = $totalStudents > 0 ? round(($todayStudents / $totalStudents) * 100) : 0;

    echo json_encode([
        "total" => [
            "count" => $totalStudents,
            "target" => $target_students,
            "percent" => $totalPercent,
            "batches" => $totalBatches,
            "valid_date" => $valid_date
        ],
        "today" => [
            "count" => $todayStudents,
            "percent" => $todayPercent
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>