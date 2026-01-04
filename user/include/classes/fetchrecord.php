<?php

/**
 * 
 */
class fetchrecord
{

   function fetchstudentbybatch()
{
    include('../configration/dbconnection.php');
    $userid = $_SESSION['id'];

    // PAGINATION
    $limit = 30;
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    if ($page < 1) $page = 1;

    $offset = ($page - 1) * $limit;

    // COUNT ROWS
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM student WHERE user_id = ?");
    $countStmt->execute([$userid]);
    $totalRows = $countStmt->fetchColumn();
    $totalPages = ceil($totalRows / $limit);

    // FETCH RECORDS
    $stmt = $conn->prepare("
        SELECT bm.name AS batch, student.*
        FROM student
        INNER JOIN batch_master bm ON bm.id = student.batchid
        WHERE student.user_id = ?
        ORDER BY student.id DESC
        LIMIT $limit OFFSET $offset
    ");
    $stmt->execute([$userid]);

    // RETURN ONLY TABLE ROWS
    ob_start();

    $serial = $offset + 1;

    while ($student = $stmt->fetch()) { ?>
        <tr>
            <td>
                <div style="display:flex; align-items:center; gap:8px;">
                    <span><?= $serial++; ?></span>
                    <input type="checkbox" class="form-check-input std_select"
                           name="std_selected[]" value="<?= $student['id'] ?>">
                </div>
            </td>
            <td><?= htmlspecialchars($student['batch']) ?></td>
            <td>
                <strong><?= htmlspecialchars($student['student_name']) ?></strong>
                (<?= htmlspecialchars($student['student_ident']) ?>)<br>
                <?= htmlspecialchars($student['student_contact']) ?><br>
                <?= htmlspecialchars($student['address']) ?>
            </td>

            <?php for ($f = 1; $f <= 5; $f++): ?>
                <td>
                    <?php if (!empty($student["data_$f"])): ?>
                        <img src="<?= $student["data_$f"] ?>" width="90" height="90">
                    <?php else: ?>
                        <img src="img/thumb.jpg" width="90" height="90">
                    <?php endif; ?>
                </td>
            <?php endfor; ?>

            <td><?= date("Y-m-d", strtotime($student['created_at'])) ?></td>

            <td>
                <button class="btn btn-success" onclick="editStudent(<?= $student['id'] ?>)">
                    <i class="fa fa-edit text-white"></i>
                </button>

                <?php if ($student['delete_button'] != 0): ?>
                    <button class="btn" onclick="detelestudent(<?= $student['id'] ?>)"
                        style="background:#D23C42;">
                        <i class="fa fa-trash text-white"></i>
                    </button>
                <?php endif; ?>
            </td>
        </tr>
    <?php }

    // PAGINATION BUTTONS
    echo "<tr><td colspan='10' class='text-center'>";

    for ($p = 1; $p <= $totalPages; $p++) {
        $active = ($p == $page) ? "btn-primary" : "btn-outline-primary";
        echo "<button class='btn $active m-1' onclick='loadPage($p)'>$p</button>";
    }

    echo "</td></tr>";

    return ob_get_clean();
}


  

   function getbatchlist()
{
    include('../configration/dbconnection.php');
  //  session_start();

    $userid = $_SESSION['id'];

    // Fetch all batches for user
    $result = $conn->prepare("SELECT * FROM batch_master WHERE userid = ?");
    $result->execute([$userid]);

    $i = 1;
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {

        $batchid = $row['id'];

        // Count students in batch
        $stmt = $conn->prepare("SELECT COUNT(*) FROM student WHERE user_id = ? AND batchid = ?");
        $stmt->execute([$userid, $batchid]);
        $studentCount = $stmt->fetchColumn();
        ?>

        <tr>
            <td><label><?php echo $i++; ?></label></td>

            <td><label><?php echo htmlspecialchars($row['name']); ?></label></td>

            <td><label><?php echo $studentCount; ?></label></td>

            <td>
                <button class="btn btn-primary btn-sm"
                    onclick="editbatch('<?php echo $row['id']; ?>', '<?php echo htmlspecialchars($row['name']); ?>')">
                    Edit
                </button>
            </td>
        </tr>

    <?php
    }
}


    function getuserlist()
    {
        include('configration/dbconnection.php');
        $result = $conn->prepare("SELECT * FROM user");
        $result->execute();
        for ($i = 1; $row = $result->fetch(); $i++) { ?>

            <tr>
                <td><label><?php echo $i ?></lable>
                </td>
                <td><label><?php echo $row['user_type'] ?></label></td>
                <td><label><?php echo $row['user_name'] ?></label></td>
                <td><label><?php echo $row['email'] ?></label></td>
                <td><label><?php echo $row['valid_date'] ?></label></td>
                <td><?php echo $row['mob_no'] ?></td>
                <td><button class='btn btn-primary btn-sm' onclick="edituser(<?php echo $row['id'] ?>)"><i class='fas fa-edit'></i></button>
                    <button class='btn btn-danger btn-sm' onclick="deleteuser(<?php echo $row['id'] ?>)"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
<?php

        }
    }

    function userlogin()
    {

        include('../configration/dbconnection.php');
        session_start();
        if (isset($_POST['logged'])) {

            $myusername = trim($_POST['username']);
            $mypassword = trim($_POST['password']);

            $result = $conn->prepare("SELECT * FROM user WHERE `user_name` = '$myusername' AND `user_password`='$mypassword' AND `status`='A' ");
            $result->execute();
            if ($result->rowCount() > 0) {
                $row = $result->fetch();
                //session_register("myusername");
                $_SESSION['id']  = $row['id'];
                $_SESSION['username'] = $row['user_name'];
                $_SESSION['allow'] = $row['u_allow'];
                header("Location: add_student");
            } else {
                echo "<div class='list-group-item list-group-item-danger'>Your Login Name or Password is invalid</div>";
            }
        }
    }

    function transferuserid()
    {
        include('../configration/dbconnection.php');

        if (isset($_POST['submit'])) {
            $user_name = trim($_POST['useridtrnasfer']);
            $student_ids = trim($_POST['selectedCheckStudent']);

            // If no student selected
            if (empty($student_ids)) {
                echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'No Record Selected',
                text: 'Please select at least one student.',
                confirmButtonText: 'OK'
            });
        </script>";
                exit;
            }

            // Check user exists
            $get_user_id  = $conn->prepare('SELECT id FROM admin_user_login WHERE user_name = ?');
            $get_user_id->execute([$user_name]);
            $row = $get_user_id->fetch();

            // USER NOT FOUND → No reload
            if (!$row) {
                echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'User Not Found',
                text: 'The entered user does not exist.',
                confirmButtonText: 'OK'
            });
        </script>";
                exit;
            }

            $user_id = $row['id'];

            if (!empty($user_id)) {
                $ids = explode(',', $student_ids);

                try {
                    $stmt = $conn->prepare("UPDATE student SET user_id = ? WHERE id = ?");
                    foreach ($ids as $id) {
                        $stmt->execute([$user_id, $id]);
                    }

                    // SUCCESS → Reload page
                    echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Transfer Successful',
                    text: 'Students transferred successfully!',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            </script>";
                } catch (PDOException $e) {

                    // ERROR → Reload page
                    echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error Occurred',
                    text: '" . $e->getMessage() . "',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            </script>";
                }
            } else {
                // Catch-all (should never reach but safe)
                echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Missing Data',
                text: 'User ID or Student IDs are missing.',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                }
            });
        </script>";
            }
        }
    }
}

?>