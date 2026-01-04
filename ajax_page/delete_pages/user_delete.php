<?php
include ("../../configration/dbconnection.php") ;
 $id = $_POST['id'];
 $sql = $conn->prepare("DELETE FROM admin_user_login WHERE id=$id");
 $sql->execute();
 echo "Succesfully Removed";
?>