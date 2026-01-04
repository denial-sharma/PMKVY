<?php

class user_insert
{


  // public function user_insert_data()
  // {
  //   // Check if form is submitted
  //   if (isset($_POST['submit'])) {

  //     // Include DB connection
  //     include('configration/dbconnection.php');

  //     // Get form inputs
  //     $user_type     = trim($_POST['user_type']);
  //     $user_name     = trim($_POST['user_name']);
  //     $user_password = trim($_POST['user_password']); // Secure password
  //     $user_email    = trim($_POST['user_email']);
  //     $user_mob_no   = trim($_POST['user_mob_no']);
  //     $v_till        = trim($_POST['v_till']);
  //     $address       = trim($_POST['address']);
  //     $u_allow       = trim($_POST['allow']);
  //     $used          = trim($_POST['use']);
  //     $allow_date    = trim($_POST['allow_date']);
  //     $status        = 'A'; // Default status
  //     // $now           = date('Y-m-d');

  //     try {
  //       $stmt = $conn->prepare("INSERT INTO user (
  //               user_type,user_name, user_password, email, mob_no, valid_date, addrs, 
  //               u_allow, used, allow_date, status
  //           ) VALUES (
  //               ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
  //           )");

  //       $stmt->execute([
  //         $user_type,
  //         $user_name,
  //         $user_password,
  //         $user_email,
  //         $user_mob_no,
  //         $v_till,
  //         $address,
  //         $u_allow,
  //         $used,
  //         $allow_date,
  //         $status
  //       ]);

  //       echo '<div class="alert alert-success">User inserted successfully.</div>';
  //     } catch (PDOException $e) {
  //       echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
  //     }
  //   }
  // }

  public function user_update()
  {
    // Check if form is submitted
    if (isset($_POST['submit'])) {

      // Include DB connection
      include('configration/dbconnection.php');

      // Get form inputs

      $student_name     = trim($_POST['stu_name']);
      $student_contact = trim($_POST['stu_contact']); // Secure password
      $address    = trim($_POST['address']);
      $student_ident   = trim($_POST['identification_no']);
      $id        = trim($_POST['stu_id']);
      try {
        $stmt = $conn->prepare("UPDATE student SET student_name = :student_name, student_contact = :student_contact,
    address = :address, student_ident = :student_ident WHERE id = :id");

        $stmt->bindParam(':student_name', $student_name);
        $stmt->bindParam(':student_contact', $student_contact);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':student_ident', $student_ident);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
           echo '<div class="alert alert-success">Student updated successfully.</div>';
        } else {
          echo "Error updating record";
        }
       
      } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
      }
    }
  }
}
