<?php

class user_insert
{


  public function user_insert_data()
  {
    // Check if form is submitted
    if (isset($_POST['submit'])) {

      // Include DB connection
      include('configration/dbconnection.php');

      // Get form inputs
      $user_id = trim($_POST['id']);
      $user_type     = trim($_POST['user_type']);
      $user_name     = trim($_POST['user_name']);
      $user_password = trim($_POST['user_password']); // Secure password
      $v_till        = trim($_POST['v_till']);
      $u_allow       = trim($_POST['allow']);
      $role_id      = '2';
      $status        = 'A'; // Default status

      try {
        $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM admin_user_login");
        $countStmt->execute();
        $count = $countStmt->fetchColumn();
        if ($count >= 2000) {
            echo '<div class="alert alert-danger">Limit Exceeded! Maximum 2000 users allowed.</div>';
        } else {
        if (empty($user_id)) {
          $stmt = $conn->prepare("INSERT INTO admin_user_login (user_type,user_name, user_password, valid_date, 
                u_allow, status ,role_id) VALUES (?, ?, ?, ?, ?, ?,?)");
          $stmt->execute([
            $user_type,
            $user_name,
            $user_password,
            $v_till,
            $u_allow,
            $status,
            $role_id
          ]);

          echo '<div class="alert alert-success">User inserted successfully.</div>';
        } else {
          $stmt = $conn->prepare("UPDATE admin_user_login SET user_name = ?, user_password = ?, valid_date = ?, u_allow = ?,
        WHERE id = ?");
          $updated = $stmt->execute([
            $_POST['user_name'],
            $_POST['user_password'],
            $_POST['v_till'],
            $_POST['allow'],
            $_POST['id']
          ]);
          if ($updated) {
            echo '<div class="alert alert-success">User update successfully.</div>';
          } else {
            echo '<div class="alert alert-danger">Error updating user.</div>';
          }
        }
      } 
    }catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
      }
      
    }
  }
}
