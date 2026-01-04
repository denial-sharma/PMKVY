<?php
include("../../configration/dbconnection.php");
$id = $_POST['id'];
$stmt = $conn->prepare("SELECT * FROM admin_user_login WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
echo json_encode($data);
