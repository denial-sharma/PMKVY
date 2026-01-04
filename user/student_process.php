<?php
ob_clean(); 
header('Content-Type: application/json');

session_start();
// Use __DIR__ for reliable pathing, assuming 'configration' is a folder inside the current script's directory's parent.
include('../configration/dbconnection.php');

function saveBase64Image($base64String, $folder = "uploads/")
{

    if (empty($base64String)) {
        return NULL;
    }

    // Remove "data:image/png;base64," or similar
    if (strpos($base64String, 'base64,') !== false) {
        $base64String = explode('base64,', $base64String)[1];
    }

    $imageData = base64_decode($base64String);

    if (!$imageData) {
        return NULL; // invalid base64
    }

    // create folder if not exists
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    // unique filename
    $filename = $folder . uniqid("finger_", true) . ".png";

    // save image
    file_put_contents($filename, $imageData);

    return $filename;  // return file path for DB
}


// Set the user_id from session
// IMPORTANT: Always check if the session variable is set before using it.
if (!isset($_SESSION['id'])) {
    // Handle unauthenticated user gracefully
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}
$user_id = $_SESSION['id'];

// Get POST data - Added array key check and trimming for safety
$batchid   = isset($_POST['batch_id']) ? trim($_POST['batch_id']) : '';
$student_ident   = isset($_POST['student_ident']) ? trim($_POST['student_ident']) : '';
$student_name    = isset($_POST['student_name']) ? trim($_POST['student_name']) : '';
$student_contact = isset($_POST['contact_no']) ? trim($_POST['contact_no']) : '';
$student_address = isset($_POST['postal_address']) ? trim($_POST['postal_address']) : '';
$data1 = saveBase64Image($_POST['pic1'] ?? NULL);
$data2 = saveBase64Image($_POST['pic2'] ?? NULL);
$data3 = saveBase64Image($_POST['pic3'] ?? NULL);
$data4 = saveBase64Image($_POST['pic4'] ?? NULL);
$data5 = saveBase64Image($_POST['pic5'] ?? NULL);


// Default status
$status = 'pending';

// Ensure the response is treated as JSON
//header('Content-Type: application/json');

// Insert into database
try {
    // ----------------------------------------------------------------------------------
    // CORRECTION: The INSERT statement listed 11 columns, but only had 10 placeholders.
    // I have added the missing 11th placeholder (?) to match the 11 variables in execute().
    // ----------------------------------------------------------------------------------

    $get_user_id  = $conn->prepare('SELECT a.u_allow, COUNT(s.id) AS usercount
FROM admin_user_login a
LEFT JOIN student s ON s.user_id = a.id
WHERE a.id = ?;
');
    $get_user_id->execute([$user_id]);
    $row = $get_user_id->fetch();
    $allowed = $row['u_allow'];
    $usercount = $row['usercount'];
    if ($usercount >= $allowed) {
        echo json_encode(['success' => false, 'message' => 'Allowed Limit Reacheded !! Cannot add more students.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO student (`batchid,
        `user_id, student_ident, student_name, student_contact, address, status,
        `data_1`, `data_2`, `data_3`, `data_4`, `data_5`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $batchid,
        $user_id,
        $student_ident,
        $student_name,
        $student_contact,
        $student_address,
        $status,
        $data1,
        $data2,
        $data3,
        $data4,
        $data5
    ]);


    // Check if any row was affected
    if ($stmt->rowCount()) {
        echo json_encode([
            'success' => true,
            'message' => 'Student inserted successfully',
            'id' => $conn->lastInsertId() // Optionally return the new student's ID
        ]);
        exit;
    } else {
        // This might happen if the query ran without error but no row was inserted (unlikely with simple INSERT)
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Insert failed, but no specific error was reported.']);
    }
} catch (PDOException $e) {
    // Handle database errors
    http_response_code(500); // Internal Server Error
    error_log("Database Error: " . $e->getMessage()); // Log the error for developer
    // Return a generic error message to the client
    echo json_encode(['success' => false, 'message' => 'A database error occurred.']);
} 