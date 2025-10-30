
<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';  // Database Connection

// Get program ID from the 
$id = isset($_POST['id']) ? $_POST['id'] : (isset($_GET['id']) ? $_GET['id'] : null);
//$id = isset($_GET['id']) ? $_GET['id'] : null;
$program_name = $description = $available_seats="" ;
$image_path = $pdf_path = "";

// Fetch program details if ID is provided (for editing)
if ($id) {
    $query = "SELECT * FROM programs WHERE program_id = $id";
    $result = mysqli_query($mysqli, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $program_name = $row['program_name'];
        $description = $row['description'];
        $available_seats = $row['a_seats'];
        // $ssc_weightage = $row['ssc_weightage'];
        // $hssc_weightage = $row['hssc_weightage'];
        // $course_overview = $row['course_overview'];
        $image_path = $row['image'];
        $pdf_path = $row['pdf'];
    }
}

// Handle form submission for editing program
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

    //------------------------------ Update program details----------------------------------//
    $query = "UPDATE programs SET 
        program_name='$program_name', 
        description='$description', 
        a_seats='$available_seats', 
        image='$image_path', 
        pdf='$pdf_path' 
        WHERE program_id=$id";

    // Execute the query and check for success
    if (mysqli_query($mysqli, $query)) {
        header("Location: manageprogram.php");  // Redirect after successful update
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
    <title>Edit Program</title>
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
        <div class="header">Edit Program</div>

        <!-- -------------------------- Form for Adding Program ----------------- -->
        <div class="box">
            <form action="editprogram.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $id; ?>">



                <!-- ------------------------ Program Name Input -------------------- -->
                <label>Program Name:</label>
                <input type="text" placeholder="Enter Program Name" name="program_name" value="<?php echo $program_name ?>"  required>

                <!-- --------------------- Program Description --------------------- -->
                <label>Description:</label>
                <textarea rows="4" placeholder="Enter Program Description" name="description" required><?php echo htmlspecialchars($description); ?></textarea>

                <!-- ---------------------- Available Seats Input -------------------- -->
                <label>Available Seats:</label>
                <input type="number" placeholder="Enter Total Seats" name="available_seats" value="<?php echo $available_seats ?>"  required>

                <!-- -------------------- Eligibility Criteria --------------------- -->
                <!-- <label>Eligibility Criteria:</label> -->
                <!-- <div class="eligibility-container"> -->
                    <!-- <div> -->
                        <!-- <label class="subheading">SSC Minimum Weightage:</label> -->
                        <!-- <input type="number" placeholder="Enter SSC Weightage %" name="ssc_weightage" value="<?php echo $ssc_weightage ?>" required> -->
                    <!-- </div> -->
                    <!-- <div> -->
                        <!-- <label class="subheading">HSSC Minimum Weightage:</label> -->
                        <!-- <input type="number" placeholder="Enter HSSC Weightage %" name="hssc_weightage" value="<?php echo $hssc_weightage ?>" required> -->
                    <!-- </div> -->
                <!-- </div> -->

                <!-- -------------------- Other Detail Section -------------------- -->
                <!-- <label class="subheading">Other-Details</label> -->
                <!-- <textarea rows="3" placeholder="Enter Other Details" name="course_overview"  required><?php echo htmlspecialchars($course_overview); ?></textarea> -->


                                <!-- ------------------------ Program Image Upload ------------------ -->
                                <label>Program Image:</label>
                <?php if ($image_path): ?>
                    <img src="<?php echo $image_path; ?>" alt="Current Image" width="100"><br>
                <?php endif; ?>
                <input type="file" name="image"><br>
                <!-- -------------------- Course Outline (PDF) Upload ----------------- -->

                <label>Course Outline (PDF):</label>
                <?php if ($pdf_path): ?>
                    <a href="<?php echo $pdf_path; ?>" target="_blank">View Current PDF</a><br>
                <?php endif; ?>
                <input type="file" name="pdf"><br>



                <!-- ------------------------ Submit Button ------------------------ -->
                <button class="submit-btn" name="submit" type="submit">Add Program</button>
            </form>
        </div>
    </div> <!-- Closing div for .section2 -->
</body>

</html>

       