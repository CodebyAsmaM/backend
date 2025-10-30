<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';  // Database Connection


$new_subject_id = isset($_GET['new_subject_id']) ? intval($_GET['new_subject_id']) : 0;




// Fetch all subjects for dropdowns
$subjects = $mysqli->query("SELECT subject_id, subject_name FROM hssc_subjects");
$subject_list = [];
while ($row = $subjects->fetch_assoc()) {
    $subject_list[] = $row;
}


// Handle combination submission
if (isset($_POST['submit'])) {
    $combination_name = $_POST['combination_name'];
    $subject1 = intval($_POST['subject1']);
    $subject2 = intval($_POST['subject2']);
    $subject3 = intval($_POST['subject3']);


    // Check if combination already exists
    $check = $mysqli->prepare("SELECT combination_id FROM hssc_subject_combinations WHERE subject_1=? AND subject_2=? AND subject_3=?");
    $check->bind_param("iii", $subject1, $subject2, $subject3);
    $check->execute();
    $check->store_result();

  $insert = $mysqli->prepare("INSERT INTO hssc_subject_combinations (comb_name, subject_1, subject_2, subject_3) VALUES (?, ?, ?, ?)");
$insert->bind_param("siii", $combination_name, $subject1, $subject2, $subject3);

// Execute the query and check for success
if ($insert->execute()) {
    header("Location: manageprogram.php");  // Redirect after successful insertion
    exit();
} else {
    echo "Error: " . $insert->error;  // Display error message if query fails
}}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Program</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="program.css">

</head>

<body>
    <?php include '../sidebar.php'; ?>

    <!-- -------------------------- Main Content Section -------------------------- -->
    <div class="section2">
        <!-- -------------------- Black Vertical Line ----------------------- -->
        <div class="side-line"></div>

        <!-- -------------------------- Page Header ----------------------- -->
        <div class="header">Add Subject Combination</div>

        <!-- -------------------------- Form for Adding Program ----------------- -->
        <div class="box">
            <form action="addsubjectcombination.php" method="post" enctype="multipart/form-data">
                  <!-- Program Name -->
            <label>Subject Combination Name:</label>
            <input type="text" name="combination_name" required><br><br>

                <!-- Program Name -->
                <label>Subject 1:</label>
                <select name="subject1">
                    <?php foreach ($subject_list as $sub) { ?>
                        <option value="<?= $sub['subject_id']; ?>" <?= ($sub['subject_id'] == $new_subject_id) ? 'selected' : ''; ?>>
                            <?= $sub['subject_name']; ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Subject 2:</label>
                <select name="subject2">
                    <?php foreach ($subject_list as $sub) { ?>
                        <option value="<?= $sub['subject_id']; ?>"><?= $sub['subject_name']; ?></option>
                    <?php } ?>
                </select>

                <label>Subject 3:</label>
                <select name="subject3">
                    <?php foreach ($subject_list as $sub) { ?>
                        <option value="<?= $sub['subject_id']; ?>"><?= $sub['subject_name']; ?></option>
                    <?php } ?>
                </select>

                <!-- Submit Button -->
                <button class="submit-btn" type="submit" name="submit">Add combination</button>
            </form>
        </div>
    </div>
</body>

</html>