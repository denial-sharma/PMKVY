<?php
ob_start(); // buffer all output
header('Content-Type: application/json');

$uploadDir = "videos/";
if (!is_dir($uploadDir))
    mkdir($uploadDir, 0777, true);

ini_set('log_errors', 1);
ini_set('error_log', 'php-error.log');

$videoIndex = $_POST['video_index'] ?? null;
$fileKey = "video_$videoIndex";

if (!$videoIndex || !isset($_FILES[$fileKey])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'File not received by server.']);
    exit;
}

$uploadedFile = $_FILES[$fileKey];

if ($uploadedFile['error'] !== 0) {
    $errorMessages = [
        1 => 'The uploaded file exceeds the upload_max_filesize.',
        2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive.',
        3 => 'The file was only partially uploaded.',
        4 => 'No file was uploaded.',
        6 => 'Missing a temporary folder.',
        7 => 'Failed to write file to disk.',
        8 => 'A PHP extension stopped the upload.',
    ];
    $errorCode = $uploadedFile['error'];
    $errorMessage = $errorMessages[$errorCode] ?? 'Unknown upload error.';
    ob_clean();
    echo json_encode(['success' => false, 'message' => $errorMessage]);
    exit;
}

$ext = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));

// ✅ Allow both video and image formats
$allowedExtensions = [
    // Videos
    'mp4',
    'mov',
    'webm',
    'avi',
    '3gp',
    // Images
    'jpg',
    'jpeg',
    'png',
    'gif',
    'webp'
];

if (!in_array($ext, $allowedExtensions)) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unsupported file format.']);
    exit;
}

$fileName = uniqid("upload_{$videoIndex}_") . '.' . $ext;
$filePath = $uploadDir . $fileName;

if (move_uploaded_file($uploadedFile['tmp_name'], $filePath)) {
    ob_clean();
    echo json_encode(['success' => true, 'fileName' => $fileName]);
} else {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Upload failed while saving the file.']);
}
exit;
