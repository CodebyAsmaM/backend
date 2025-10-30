<?php
include '../dbconnection.php';

// Fetch all programs for dropdown
$programs = $mysqli->query("SELECT program_id, program_name, a_seats FROM programs ORDER BY program_name");

$preview = [];
$generatedList = [];
$msg = '';
$alreadyGenerated = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $program_id = intval($_POST['program_id']);

    // Check if merit list already generated
    $check = $mysqli->prepare("
        SELECT COUNT(*) AS count_selected
        FROM applications
       WHERE program_id = ? AND status IN ('accepted','shortlisted')
    ");
    $check->bind_param("i", $program_id);
    $check->execute();
    $resultCheck = $check->get_result()->fetch_assoc();
    if ($resultCheck['count_selected'] > 0) {
        $alreadyGenerated = true;
        $msg = "⚠️ Merit list for this program is already generated. Duplicate generation is not allowed.";
    }

    // 1️⃣ Preview rankings (before saving merit list, only if not already generated)
    if (!$alreadyGenerated) {
        $stmt = $mysqli->prepare("
            SELECT a.application_id, a.applicant_id, ap.full_name, ap.merit_score, a.priority
            FROM applications a
            JOIN applicants ap ON ap.applicant_id = a.applicant_id
            WHERE a.program_id = ? AND a.status = 'verified'
            ORDER BY ap.merit_score DESC, a.priority ASC, a.created_at ASC


          
        ");
        $stmt->bind_param("i", $program_id);
        $stmt->execute();
        $preview = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 2️⃣ If confirmed, generate merit list
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes' && !$alreadyGenerated) {
        $mysqli->query("CALL sp_generate_merit_list($program_id)");
        $msg = "✅ Merit list generated successfully for Program ID $program_id.";

        // 3️⃣ Fetch the generated merit list for display
        $stmt2 = $mysqli->prepare("
            SELECT a.application_id, a.applicant_id, ap.full_name, a.merit_position, a.priority
            FROM applications a
            JOIN applicants ap ON ap.applicant_id = a.applicant_id
            WHERE a.program_id = ? AND a.status = 'selected'
            ORDER BY a.merit_position ASC
        ");
        $stmt2->bind_param("i", $program_id);
        $stmt2->execute();
        $generatedList = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Generate Merit List</title></head>
<body>
<h2>Generate Merit List</h2>

<?php if ($msg) echo "<p style='color:" . ($alreadyGenerated ? 'red' : 'green') . ";'>$msg</p>"; ?>

<!-- Program Selection Form -->
<form method="post">
    <label>Select Program:</label>
    <select name="program_id" required>
        <?php while ($p = $programs->fetch_assoc()): ?>
            <option value="<?= $p['program_id'] ?>" <?= (isset($_POST['program_id']) && $_POST['program_id']==$p['program_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['program_name']) ?> (Seats: <?= $p['a_seats'] ?>)
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Preview Ranking</button>
</form>

<!-- Preview Table -->
<?php if (!empty($preview) && !isset($_POST['confirm'])): ?>
    <h3>Preview Ranking (Before Saving)</h3>
    <table border ="1" cellpadding="5">
        <tr><th>Rank</th><th>Applicant ID</th><th>Name</th><th>Score</th><th>Priority</th></tr>
        <?php $rank = 1; foreach ($preview as $row): ?>
            <tr>
                <td><?= $rank++ ?></td>
                <td><?= $row['applicant_id'] ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= $row['merit_score'] ?></td>
                <td><?= $row['priority'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Confirm Button -->
    <form method="post">
        <input type="hidden" name="program_id" value="<?= intval($_POST['program_id']) ?>">
        <input type="hidden" name="confirm" value="yes">
        <button type="submit">Generate & Save Merit List</button>
    </form>
<?php endif; ?>

<!-- Generated Merit List Table -->
<?php if (!empty($generatedList)): ?>
    <h3>Generated Merit List</h3>
    <table border="1" cellpadding="5">
        <tr><th>Merit Position</th><th>Applicant ID</th><th>Name</th><th>Priority</th></tr>
        <?php foreach ($generatedList as $row): ?>
            <tr>
                <td><?= $row['merit_position'] ?></td>
                <td><?= $row['applicant_id'] ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= $row['priority'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
