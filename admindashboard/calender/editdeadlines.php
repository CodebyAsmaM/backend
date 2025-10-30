<?php
 include_once('../../adminlogin_signup/sessioncheck.php');
include '../dbconnection.php'; // Database Connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch existing deadline details from academic_calendar
    $query = "SELECT * FROM academic_calendar WHERE event_id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $deadline = $result->fetch_assoc();
}

// Handle form submission for updating deadline
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_type = $_POST['event_type'];
    $system_phase = $_POST['system_phase'];
    $batch = $_POST['batch'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $visibility = $_POST['visibility'];

    // Update in academic_calendar
    $query = "UPDATE academic_calendar 
              SET title = ?, description = ?, event_type = ?, system_phase = ?, batch = ?, start_date = ?, end_date = ?, visibility = ? 
              WHERE event_id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssssssssi", $title, $description, $event_type, $system_phase, $batch, $start_date, $end_date, $visibility, $id);
    $stmt->execute();

    // Redirect
    header("Location: managedeadlines.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Deadline</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include '../sidebar.php'; ?>
<div class="section2">
    <div class="side-line"></div>
    <div class="header">Edit Deadline</div>

    <div class="box">
        <form action="" method="post">
            <label>Title:</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($deadline['title']); ?>" required>

            <label>Description:</label>
            <textarea name="description" required><?php echo htmlspecialchars($deadline['description']); ?></textarea>

            <label>Event Type:</label>
            <select name="event_type" required>
                <option value="admission_phase" <?php if($deadline['event_type'] == 'admission_phase') echo 'selected'; ?>>Admission Phase</option>
                <option value="fee_window" <?php if($deadline['event_type'] == 'fee_window') echo 'selected'; ?>>Fee Window</option>
                <option value="custom" <?php if($deadline['event_type'] == 'custom') echo 'selected'; ?>>Custom</option>
            </select>

            <label>System Phase:</label>
            <select name="system_phase">
                <?php foreach (['I','II','III','IV','V','VI'] as $phase): ?>
                    <option value="<?php echo $phase; ?>" <?php if($deadline['system_phase'] == $phase) echo 'selected'; ?>><?php echo $phase; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Batch:</label>
            <select name="batch">
                <?php foreach (['1','2','3'] as $b): ?>
                    <option value="<?php echo $b; ?>" <?php if($deadline['batch'] == $b) echo 'selected'; ?>><?php echo $b; ?></option>
                <?php endforeach; ?>
            </select>
