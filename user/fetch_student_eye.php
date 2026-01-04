<?php
session_start();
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
    SELECT *
    FROM student
    WHERE student.user_id = ?
    ORDER BY student.id DESC
    LIMIT $limit OFFSET $offset
");
$stmt->execute([$userid]);

ob_start();  // Capture HTML output

$serial = $offset + 1;

while ($student = $stmt->fetch()) {
?>
    <tr>
        <td>
            <div style="display:flex; align-items:center; gap:8px;">
                <span><?= $serial++; ?></span>
                <input type="checkbox" class="form-check-input std_select"
                       name="std_selected[]" value="<?= $student['id'] ?>">
            </div>
        </td>

        <td>
            <strong><?= htmlspecialchars($student['student_name']) ?></strong>
            (<?= htmlspecialchars($student['student_ident']) ?>)<br>
            <?= htmlspecialchars($student['student_contact']) ?>
        </td>

        <?php for ($f = 1; $f <= 4; $f++): ?>
            <td>
               <?php if (!empty($student["data_$f"])): ?>
                    <video width="180" height="140" controls class="">
                        <source src="videos/<?= $student["data_$f"] ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                <?php else: ?>
                    <img src="img/thumb.jpg" width="90" height="90" alt="No video available">
                <?php endif; ?>

            </td>
        <?php endfor; ?>
    </tr>
<?php
}

// PAGINATION
?>
<tr>
    <td colspan="10" class="text-center">

        <?php for ($p = 1; $p <= $totalPages; $p++): 
            $active = ($p == $page) ? "btn-primary" : "btn-outline-primary";
        ?>
            <button class="btn <?= $active ?> m-1"
                    onclick="loadPage(<?= $p ?>)">
                <?= $p ?>
            </button>
        <?php endfor; ?>

    </td>
</tr>

<?php
echo ob_get_clean();   // Output everything
?>
