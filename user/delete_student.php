<?php
include ("../configration/dbconnection.php") ;
 $id = $_POST['id'];
 $send_delete_button = 'DB';
 $sql = $conn->prepare("DELETE FROM student WHERE id=$id");
 $sql->execute();
?>