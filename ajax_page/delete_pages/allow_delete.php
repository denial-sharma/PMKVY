<?php
include ("../../configration/dbconnection.php");

$id = $_POST['id'];
$send_delete_button = 'DB';

// Update admin_user_login
$sql = $conn->prepare("UPDATE admin_user_login SET allow_delete = ? WHERE id = ?");
$sql->execute(['checked', $id]);

// Update student table
$sqls = $conn->prepare("UPDATE student SET delete_button = ? WHERE user_id = ?");
$sqls->execute([$send_delete_button, $id]);
?>
