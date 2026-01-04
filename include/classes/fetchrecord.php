<?php

/**
 * 
 */
class fetchrecord
{

	  function getbatch()
    {
        include('configration/dbconnection.php');
        //session_start();
        $userid = $_SESSION['id'];
        $result = $conn->prepare("SELECT * FROM batch_master where userid= $userid");
        $result->execute();
        for ($i = 1; $row = $result->fetch(); $i++) { ?>
            <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
        <?php
        }
    }

	function getuserlist()
	{
		include('configration/dbconnection.php');
		$result = $conn->prepare("SELECT * FROM admin_user_login where role_id = 2 ORDER BY id DESC");
		$result->execute();

		for ($i = 1; $row = $result->fetch(); $i++) {
			$allowDate = $row['allow_date'];
			$today = date('Y-m-d');
			$diffDays = 0;
			$id = $row['id'];

			if (!empty($allowDate)) {
				$diff = date_diff(date_create($allowDate), date_create($today));
				$diffDays = $diff->days;
			}
?>
			<tr>
				<td class="text-center"><label><?php echo $i ?></label></td>
				<td class="text-center"><label class=""><?php echo $row['user_type'] ?></label></td>
				<td class="text-center"> <input type="text" class="text-center form-control box-shadow "
						value="<?php echo $row['user_name'] ?>" style="width:auto;" readonly></td>
				<td class="text-center"><input type="text" class="text-center form-control box-shadow "
						value=" <?php echo $row['user_password'] ?>" style="width:auto;" readonly></td>
				<td class="text-center"><input type="text" class="text-center form-control box-shadow "
						value="<?php echo $row['valid_date'] ?>" style="width:auto;" readonly></td>
				<td class="text-center">
					<?php
					$results = $conn->prepare("SELECT count(id) as used FROM `student` WHERE user_id= $id");
					$results->execute();
					$rows = $results->fetch();
					?>
					<input type="text" class="text-center form-control box-shadow " value="<?php echo $rows['used'] ?>"
						readonly>
				</td>
				<td class="text-center"><input type="text" class="text-center form-control box-shadow "
						value="<?php echo $row['u_allow'] ?>" style="width:auto;" readonly></td>
				
				<td class="text-center">
					<input type="checkbox" class="form-check-input"  onchange="senddeletebutton(<?php echo $row['id']; ?>)" <?php echo ($row['allow_delete'] == 'checked') ? 'checked' : ''; ?>>
				</td>

				<td class="text-center">
					<button class='btn btn-primary btn-sm' style="float: left;" data-bs-toggle="modal" data-bs-target="#exampleModal"
						onclick="edituser('<?php echo $row['id']; ?>','<?php echo htmlspecialchars($row['user_name']); ?>','<?php echo htmlspecialchars($row['user_password']); ?>','<?php echo htmlspecialchars($row['valid_date']); ?>','<?php echo htmlspecialchars($row['u_allow']); ?>')">
						<i class='bi bi-pen-fill'></i>
					</button>
					<button class='btn btn-danger btn-sm' onclick="deleteuser(<?php echo $row['id'] ?>)">
						<i class="bi bi-trash-fill"></i>
					</button>
					<?php //} 
					?>
				</td>
			</tr>
		<?php
		}
	}

	function adminlogin()
	{

		include('configration/dbconnection.php');
		session_start();
		if (isset($_POST['logged'])) {

			$myusername = trim($_POST['username']);
			$mypassword = trim($_POST['password']);

			$result = $conn->prepare("SELECT * FROM admin_user_login WHERE `user_name` = '$myusername' AND `user_password`='$mypassword' AND `status`='A' ");
			$result->execute();
			if ($result->rowCount() > 0) {
				$row = $result->fetch();
				$today = date('Y-m-d');
				$allowdate = $row['valid_date'];

				switch ($row['role_id']) {

					case 1:
						$_SESSION['id'] = $row['id'];
						header("Location: dashboard");
						exit;

					case 2:

						// ❌ If today == allow date, block login
						if ($today == $allowdate) {
							echo "<div class='list-group-item list-group-item-danger'>Your access has expired. Please contact admin.</div>";
							//$_SESSION['error'] = "Your access has expired. Please contact admin.";
							//header("Location: login"); // or any error page
							exit;
						}else{

						// ✅ Allow login
						$_SESSION['id'] = $row['id'];
						$_SESSION['username'] = $row['user_name'];
						$_SESSION['allow'] = $row['u_allow'];
						header("Location: user/dashboard");
						exit;
						}
				}

			} else {
				echo "<div class='list-group-item list-group-item-danger'>Your Login Name or Password is invalid</div>";
			}
		}
	}
}

?>