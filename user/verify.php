<?php
if (!isset($_POST['piddata'])) {
    die("PID data missing");
}
$pidXML = $_POST['piddata'];

$xml = simplexml_load_string($pidXML);

if ($xml === false) {
    die("Invalid PID XML");
}

$errCode = (string)$xml->Resp['errCode'];

if ($errCode !== "0") {
    echo "Biometric Error: " . $xml->Resp['errInfo'];
    exit;
}



// Save PID
file_put_contents("pid.xml", $pidXML);

// OPTIONAL: Send to Aadhaar / KUA / AUA server
// using cURL

echo "PID received successfully";
?>
