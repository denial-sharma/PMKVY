<?php
ob_clean();
header('Content-Type: application/json');

session_start();
// Use __DIR__ for reliable pathing, assuming 'configration' is a folder inside the current script's directory's parent.
include(__DIR__ . '/../configration/dbconnection.php');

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

$batch_id     = isset($_POST['batchid']) ? trim($_POST['batchid']) : '';
$batch_name   = isset($_POST['batch_name']) ? trim($_POST['batch_name']) : '';

// Insert into database
try {
    if ($batch_id) {
        // Update existing batch
        $stmt = $conn->prepare("UPDATE batch_master SET name = ? WHERE id = ? AND userid = ?");
        $stmt->execute([
            $batch_name,
            $batch_id,
            $user_id
        ]);

        if ($stmt->rowCount()) {
            echo json_encode([
                'success' => true,
                'message' => 'Batch updated successfully'
            ]);
            exit;
        } else {
            // No rows affected means either the ID was invalid or data was the same
            echo json_encode([
                'success' => false,
                'message' => 'No changes made'
            ]);
            exit;
        }
    } else {
        // Insert new batch
        //     $get_user_id  = $conn->prepare('SELECT a.u_allow, sum(bm.value) AS usercount FROM admin_user_login a
        //  LEFT JOIN batch_master bm ON bm.userid = ? WHERE a.id = ?');
        //     $get_user_id->execute([$user_id, $user_id]);
        //     $row = $get_user_id->fetch();
        //     $allowed = $row['u_allow'];
        //     $usercount = $row['usercount'];
        //     if ($usercount == $allowed) {
        //         echo json_encode(['success' => false, 'message' => 'Limit reached. Cannot add more batch.']);
        //         exit;
        //     }
        // }
        $stmt = $conn->prepare("INSERT INTO batch_master ( `userid`, `name`) VALUES (?, ?)");

        $stmt->execute([
            $user_id,
            $batch_name
        ]);

        // Check if any row was affected
        if ($stmt->rowCount()) {
            echo json_encode([
                'success' => true,
                'message' => 'Batch inserted successfully',
                'id' => $conn->lastInsertId() // Optionally return the new batch's ID
            ]);
            exit;
        } else {
            // This might happen if the query ran without error but no row was inserted (unlikely with simple INSERT)
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Insert failed, but no specific error was reported.']);
        }
    }
} catch (PDOException $e) {
    // Handle database errors
    http_response_code(500); // Internal Server Error
    error_log("Database Error: " . $e->getMessage()); // Log the error for developer
    // Return a generic error message to the client
    echo json_encode(['success' => false, 'message' => 'A database error occurred.']);
}
