<?php
include_once('../../adminlogin_signup/sessioncheck.php');
include '../dbconnection.php'; // Database connection

if (isset($_POST['submit'])) {
    // Get form data
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_type = $_POST['event_type'];
    $system_phase = $_POST['system_phase'];
    $batch = $_POST['batch'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $visibility = $_POST['visibility'];

    // Insert into academic_calendar
    $sql = "INSERT INTO academic_calendar 
            (title, description, event_type, system_phase, batch, start_date, end_date, visibility) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssssisss", $title, $description, $event_type, $system_phase, $batch, $start_date, $end_date, $visibility);

    if ($stmt->execute()) {
    $batch = (int) $_POST['batch'];  // ensure integer

    if (in_array($batch, [1, 2, 3])) {
        if ($mysqli->multi_query("CALL sp_generate_merit_list($batch)")) {
            // consume all results
            do {
                if ($res = $mysqli->store_result()) {
                    $res->free();
                }
            } while ($mysqli->more_results() && $mysqli->next_result());
        } else {
            echo "Procedure Error: " . $mysqli->error;
        }
    }

    header("Location: managedeadlines.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}


    $stmt->close();
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Deadline</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include '../sidebar.php'; ?>
<div class="section2">
    <div class="side-line"></div>
    <div class="header">Add Deadline</div>

    <div class="box">
        <form action="" method="post">
            <label>Title:</label>
            <input type="text" name="title" placeholder="Enter Title" required>

            <label>Description:</label>
            <textarea name="description" placeholder="Enter Description" required></textarea>

            <label>Event Type:</label>
            <select name="event_type" required>
                <option value="admission_phase">Admission Phase</option>
                <option value="fee_window">Fee Window</option>
                <option value="custom">Custom</option>
            </select>

            <label>System Phase:</label>
            <select name="system_phase" required>
                <option value="I">I</option>
                <option value="II">II</option>
                <option value="III">III</option>
                <option value="IV">IV</option>
                <option value="V">V</option>
                <option value="VI">VI</option>
            </select>

            <label>Batch:</label>
            <select name="batch" required>
                <option value="1">Batch 1</option>
                <option value="2">Batch 2</option>
                <option value="3">Batch 3</option>
            </select>

            <label>Start Date:</label>
            <input type="date" name="start_date" required>

            <label>End Date:</label>
            <input type="date" name="end_date">

            <label>Visibility:</label>
            <select name="visibility" required>
                <option value="public">Public</option>
                <option value="private">Private</option>
                <option value="applicants_only">Applicants Only</option>
            </select>

            <button class="submit-btn" name="submit">Add Deadline</button>
        </form>
    </div>
</div>
</body>
</html>
