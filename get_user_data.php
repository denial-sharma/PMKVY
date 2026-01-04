<?php
include 'configration/dbconnection.php'; // should create $conn (PDO connection)

// Target total students

$target_students = 2000;

try {
    // Query: Total students
    $stmt = $conn->query("SELECT COUNT(*) as total FROM admin_user_login where role_id = 2");
    $totalRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalStudents = $totalRow['total'] ?? 0;

    // Query: Students added today
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT COUNT(*) as today FROM admin_user_login WHERE role_id = 2 and DATE(created_at) = :today");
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
            "percent" => $totalPercent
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