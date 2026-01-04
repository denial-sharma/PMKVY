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
$countStmt = $conn->prepare("SELECT COUNT(*) as cnt, (SELECT allow_delete from admin_user_login WHERE id = ?) as allowdelete FROM student WHERE user_id = ?");
$countStmt->execute([$userid, $userid]);
$countResult = $countStmt->fetch(PDO::FETCH_ASSOC);
$totalRows = $countResult['cnt'];
$deleteButton = $countResult['allowdelete'];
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
                   <img src="<?= $student["data_$f"] ?>" width="100" height="100" class="fingerview imgview">
                   
                    <input type="range" min="0" max="500" value="150" class="slider" oninput="adjustBrightness(this)">
                <?php else: ?>
                    <img src="img/thumb.jpg" width="90" height="90">
                <?php endif; ?>
            </td>
        <?php endfor; ?>

        <td><?= date("Y-m-d", strtotime($student['created_at'])) ?></td>

        <td>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="editStudent(<?= $student['id'] ?>)">
                <i class="fa fa-edit text-white"></i>
            </button>

            <?php if ($deleteButton == 'checked'): ?>
                <button class="btn" onclick="detelestudent(<?= $student['id'] ?>)"
                    style="background:#D23C42;">
                    <i class="fa fa-trash text-white"></i>
                </button>
            <?php endif; ?>
        </td>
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
<script>
function downloadImage(url) {
    const img = new Image();
    img.crossOrigin = "anonymous"; // important
    img.src = url;

    img.onload = function () {
        const canvas = document.createElement("canvas");
        canvas.width = img.naturalWidth;   // original width
        canvas.height = img.naturalHeight; // original height

        const ctx = canvas.getContext("2d");
        ctx.drawImage(img, 0, 0);

        // Force PNG download
        const pngUrl = canvas.toDataURL("image/png", 1.0);

        const a = document.createElement("a");
        a.href = pngUrl;
        a.download = "image.png";
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    };
}
</script>

<?php
echo ob_get_clean();   // Output everything
?>
