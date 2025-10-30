
<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';  // Database Connection

//------------------------------- Handle form submission -------------------------------------------------//
if (isset($_POST['submit'])) {
    $subject_name = $_POST['subject_name'];
   

    //------------------------------ Insert new program----------------------------------//
    $query = "INSERT INTO hssc_subjects (subject_name) 
    VALUES ('$subject_name')";

    // Execute the query and check for success
    if (mysqli_query($mysqli, $query)) {
        $last_id = mysqli_insert_id($mysqli); 
        header("Location:addsubjectcombination.php?new_subject_id=".$last_id);  // Redirect after successful insertion
        exit();
    } else {
        echo "Error: " . mysqli_error($mysqli);  // Display error message if query fails
    }
}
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
        <div class="header">Add Subject</div>

        <!-- -------------------------- Form for Adding Program ----------------- -->
        <div class="box">
        <form action="addsubject.php" method="post" enctype="multipart/form-data">
            <!-- Program Name -->
            <label>Subject Name:</label>
            <input type="text" name="subject_name" required><br><br>
         
            <!-- Submit Button -->
            <button class="submit-btn" type="submit" name="submit">Add Subject</button>
        </form>
    </div></div>
</body>
</html>