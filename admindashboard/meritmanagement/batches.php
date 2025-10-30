<?php
include '/dbconnection.php';

// ------------------ Add Batch Form Submit -------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_batch'])) {
    $program_id = intval($_POST['program_id']);
    $batch_number = intval($_POST['batch_number']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $stmt = $mysqli->prepare("INSERT INTO batches (program_id, batch_number, start_date, end_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $program_id, $batch_number, $start_date, $end_date);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Batch Added Successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $mysqli->error . "</p>";
    }
    $stmt->close();
}

// ------------------ Fetch Programs -------------------
$programs = $mysqli->query("SELECT program_id, program_name FROM programs ORDER BY program_name");

// ------------------ Fetch Batches -------------------
$batches = $mysqli->query("
    SELECT b.batch_id, b.program_id, p.program_name, b.batch_number, b.start_date, b.end_date 
    FROM batches b
    JOIN programs p ON p.program_id = b.program_id
    ORDER BY b.program_id, b.batch_number
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Batches</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        button { padding: 5px 10px; }
        button[disabled] { background: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>

    <h2>➕ Add New Batch</h2>
    <form method="POST">
        <label>Program: </label>
        <select name="program_id" required>
            <option value="">-- Select Program --</option>
            <?php while($p = $programs->fetch_assoc()): ?>
                <option value="<?= $p['program_id'] ?>"><?= $p['program_name'] ?></option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>Batch Number: </label>
        <input type="number" name="batch_number" required>
        <br><br>

        <label>Start Date: </label>
        <input type="date" name="start_date" required>
        <br><br>

        <label>End Date: </label>
        <input type="date" name="end_date" required>
        <br><br>

        <button type="submit" name="add_batch">Add Batch</button>
    </form>

    <h2>📋 All Batches</h2>
    <table>
        <tr>
            <th>Program</th>
            <th>Batch Number</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status / Action</th>
        </tr>

        <?php 
        $today = date('Y-m-d');
        while($row = $batches->fetch_assoc()): 
        ?>
        <tr>
            <td><?= $row['program_name'] ?></td>
            <td><?= $row['batch_number'] ?></td>
            <td><?= $row['start_date'] ?></td>
            <td><?= $row['end_date'] ?></td>
            <td>
                <?php if ($row['end_date'] < $today): ?>
                    <!-- Auto Adjustment Button Active -->
                    <form method="post" action="run_adjustment.php">
                        <input type="hidden" name="program_id" value="<?= $row['program_id'] ?>">
                        <input type="hidden" name="batch_number" value="<?= $row['batch_number'] ?>">
                        <button type="submit">Run Auto Adjustment</button>
                    </form>
                <?php else: ?>
                    <!-- Disabled -->
                    <button disabled>Not Available Yet</button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
