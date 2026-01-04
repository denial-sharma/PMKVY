<?php
include ("../../configration/dbconnection.php") ;
 $id = $_POST['id'];
 $send_delete_button = 'NA';
 $sql = $conn->prepare("UPDATE student SET delete_button = '$send_delete_button'  WHERE user_id=$id");
 $sql->execute();
?>