
<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';  // Database Connection

//------------------------------- Handle form submission -------------------------------------------------//
if (isset($_POST['submit'])) {
    $program_name = $_POST['program_name'];
    $description = $_POST['description'];
    $available_seats = $_POST['available_seats'];
    // $ssc_weightage = $_POST['ssc_weightage'];
    // $hssc_weightage = $_POST['hssc_weightage'];
    // $course_overview = $_POST['course_overview'];

    // ----------------------------- Define Upload Directories ------------------------- //
    $admin_upload_dir = __DIR__ . "/uploads";
    $subpages_upload_dir = dirname(__DIR__, 2) . "/subpages/program/uploads";

    // ------------------------------ Ensure All Directories Exist -------------------- //
    if (!is_dir($admin_upload_dir)) {
        mkdir($admin_upload_dir, 0777, true);
    }
    if (!is_dir($subpages_upload_dir)) {
        mkdir($subpages_upload_dir, 0777, true);
    }

    //------------------------------------ Handle Image Upload--------------------------------//
    $image_path = null; // Default value in case no image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = basename($_FILES['image']['name']);
        $image_path_admin = $admin_upload_dir . "/" . $image_name;
        $image_path_subpages = $subpages_upload_dir . "/" . $image_name;

        //--------- Move the uploaded image to the admin directory and copy to subpage----------//
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_path_admin)) {
            copy($image_path_admin, $image_path_subpages);
            $image_path = "uploads/" . $image_name; // Store relative path in DB
        } else {
            die("Image upload failed.");  // Exit if image upload fails
        }
    }

    //------------------------------ Handle PDF Upload---------------------------------------//
    $pdf_path = null; // Default value in case no PDF is uploaded
    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] == 0) {
        $pdf_name = basename($_FILES['pdf']['name']);
        $pdf_path_admin = $admin_upload_dir . "/" . $pdf_name;
        $pdf_path_subpages = $subpages_upload_dir . "/" . $pdf_name;

        //--------- Move the uploaded PDF to the admin directory and copy to subpage--------------//
        if (move_uploaded_file($_FILES["pdf"]["tmp_name"], $pdf_path_admin)) {
            copy($pdf_path_admin, $pdf_path_subpages);
            $pdf_path = "uploads/" . $pdf_name; // Store relative path in DB
        } else {
            die("PDF upload failed.");  // Exit if PDF upload fails
        }
    }

    //------------------------------ Insert new program----------------------------------//
    $query = "INSERT INTO programs (program_name, description, a_seats,image, pdf) 
    VALUES ('$program_name', '$description', '$available_seats','$image_path', '$pdf_path')";

    // Execute the query and check for success
    if (mysqli_query($mysqli, $query)) {
        header("Location: manageprogram.php");  // Redirect after successful insertion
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
        <div class="header">Add Program</div>

        <!-- -------------------------- Form for Adding Program ----------------- -->
        <div class="box">
        <form action="addprogram.php" method="post" enctype="multipart/form-data">
            <!-- Program Name -->
            <label>Program Name:</label>
            <input type="text" name="program_name" required><br><br>

            <!-- Description -->
            <label>Description:</label>
            <textarea name="description" required></textarea><br><br>

            <!-- Available Seats -->
            <label>Available Seats:</label>
            <input type="number" name="available_seats" required><br><br>

             <!-- SSC Weightage -->
            <label>SSC Weightage:</label>
            <input type="number" name="ssc_weightage" required><br><br>
            <!-- HSSC Weightage -->
             <label>HSSC Weightage:</label>
            <input type="number" name="hssc_weightage" required><br><br>

            <!-- Course Overview -->
            <!-- <label>Course Overview:</label>
            <textarea name="course_overview" required></textarea><br><br> -->

            <!-- Image Upload -->
            <label>Upload Program Image:</label>
            <input type="file" name="image" accept="image/*"><br><br>

            <!-- PDF Upload -->
            <label>Upload Program PDF:</label>
            <input type="file" name="pdf" accept="application/pdf"><br><br>

            <!-- Submit Button -->
            <button class="submit-btn" type="submit" name="submit">Add Program</button>
        </form>
    </div></div>
</body>
</html>