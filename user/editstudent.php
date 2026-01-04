<?php
 include ("../configration/dbconnection.php") ;
 $id = $_POST['id'];
  $stmt = $conn->prepare("SELECT id, student_name, student_contact, address, student_ident FROM student WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($data);
?>