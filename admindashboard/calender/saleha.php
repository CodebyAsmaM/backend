<?php
include_once('../../adminlogin_signup/sessioncheck.php');
include '../dbconnection.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_type = $_POST['event_type'];
    $system_phase = $_POST['system_phase'] ?? null;
    $batch = $_POST['batch'] ?? null;
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $visibility = $_POST['visibility'];

    $errors = [];

    // Set visibility automatically based on system_phase / event_type
    if ($event_type === 'admission_phase' && !empty($system_phase)) {
        switch ($system_phase) {
            case 'I': $visibility = 'public'; break;
            case 'II': $visibility = 'private'; break;
            case 'III': $visibility = 'applicants_only'; break;
            case 'IV': $visibility = 'private'; break;
            case 'V': $visibility = 'public'; break;
            default: $visibility = 'public'; break;
        }
    } elseif ($event_type === 'fee_window') {
        $visibility = 'public';
        $system_phase = 'V'; // auto-set Phase V
    }

    // Required field checks
    if ($event_type === 'admission_phase' && empty($system_phase)) {
        $errors[] = "System Phase is required for admission_phase events.";
    }
    if ($event_type === 'fee_window' && empty($batch)) {
        $errors[] = "Batch is required for fee_window events.";
    }

    // Date logic check
    if (!empty($end_date) && strtotime($start_date) > strtotime($end_date)) {
        $errors[] = "Start Date cannot be after End Date.";
    }

    // Duplicate checks
    $year = date('Y', strtotime($start_date));

    if ($event_type === 'admission_phase' && !empty($system_phase)) {
        $stmt = $mysqli->prepare("SELECT COUNT(*) FROM academic_calendar WHERE event_type='admission_phase' AND system_phase=? AND YEAR(start_date)=?");
        $stmt->bind_param("si", $system_phase, $year);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        if ($count > 0) $errors[] = "An admission_phase for system_phase $system_phase already exists for this academic year.";
    }

    if ($event_type === 'fee_window' && !empty($batch)) {
        $stmt = $mysqli->prepare("SELECT COUNT(*) FROM academic_calendar WHERE event_type='fee_window' AND batch=? AND YEAR(start_date)=?");
        $stmt->bind_param("si", $batch, $year);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        if ($count > 0) $errors[] = "A fee_window for batch $batch already exists for this academic year.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO academic_calendar 
                (title, description, event_type, system_phase, batch, start_date, end_date, visibility) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssssisss", $title, $description, $event_type, $system_phase, $batch, $start_date, $end_date, $visibility);

        if ($stmt->execute()) {
            // Fee window merit list procedure
            if ($event_type === 'fee_window' && in_array((int)$batch, [1,2,3])) {
                if ($mysqli->multi_query("CALL sp_generate_merit_list($batch)")) {
                    do {
                        if ($res = $mysqli->store_result()) $res->free();
                    } while ($mysqli->more_results() && $mysqli->next_result());
                }
            }
            header("Location: managedeadlines.php");
            exit();
        } else {
            $errors[] = "DB Insert Error: ".$stmt->error;
        }
        $stmt->close();
        $mysqli->close();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Deadline</title>
<link rel="stylesheet" href="../style.css">
<script>
function updateFormFields() {
    const eventType = document.querySelector('select[name="event_type"]').value;
    const systemPhaseField = document.querySelector('select[name="system_phase"]');
    const batchField = document.querySelector('select[name="batch"]');
    const visibilityField = document.querySelector('select[name="visibility"]');

    if (eventType === 'admission_phase') {
        systemPhaseField.disabled = false;
        systemPhaseField.required = true;
        batchField.disabled = true;
        batchField.required = false;

        // update visibility automatically
        switch(systemPhaseField.value) {
            case 'I': visibilityField.value='public'; break;
            case 'II': visibilityField.value='private'; break;
            case 'III': visibilityField.value='applicants_only'; break;
            case 'IV': visibilityField.value='private'; break;
            case 'V': visibilityField.value='public'; break;
            default: visibilityField.value='public';
        }

    } else if (eventType === 'fee_window') {
        batchField.disabled = false;
        batchField.required = true;
        systemPhaseField.disabled = true;
        systemPhaseField.value = 'V';
        systemPhaseField.required = false;
        visibilityField.value='public';

    } else { // custom
        systemPhaseField.disabled = true;
        systemPhaseField.required = false;
        batchField.disabled = true;
        batchField.required = false;
        visibilityField.value='public';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateFormFields();
    document.querySelector('select[name="event_type"]').addEventListener('change', updateFormFields);
    document.querySelector('select[name="system_phase"]').addEventListener('change', updateFormFields);
});

</script>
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
            <textarea name="description" placeholder="Enter Description"></textarea>

            <label>Event Type:</label>
            <select name="event_type" required>
                <option value="admission_phase">Admission Phase</option>
                <option value="fee_window">Fee Window</option>
                <option value="custom">Custom</option>
            </select>

            <label>System Phase:</label>
            <select name="system_phase">
                <option value="I">I</option>
                <option value="II">II</option>
                <option value="III">III</option>
                <option value="IV">IV</option>
                <option value="V">V</option>
                <option value="VI">VI</option>
            </select>

            <label>Batch:</label>
            <select name="batch">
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
<!-- Display errors here -->
<?php if (!empty($errors)): ?>
    <div class="form-errors" style="color:red; margin-bottom:10px;">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
            <button class="submit-btn" name="submit">Add Deadline</button>
        </form>
    </div>
</div>
</body>
</html>
