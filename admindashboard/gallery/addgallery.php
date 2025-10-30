<?php
include '../../adminlogin_signup/sessioncheck.php';
//------------------------ Database Connection------------------------//
include '../dbconnection.php'; 



//-----------------------------Handle Form Admssion-------------------//
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $date = $_POST['date'];

// ----------------------------- Define Upload Directories ------------------------- //
$admin_upload_dir = __DIR__ . "/uploads";
$subpages_upload_dir = dirname(__DIR__, 2) . "/subpages/gallery/uploads";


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



//----------------------------- Insert new gallery record----------------------------//
    $query = $image_path
        ? "INSERT INTO gallery (title, image_path, created_at) VALUES ('$title', '$image_path', '$date')"
        : "INSERT INTO gallery (title, created_at) VALUES ('$title', '$date')";

    if (mysqli_query($mysqli, $query)) {
        header("Location: managegallery.php"); // Redirect after successful insertion
        exit();
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }
}
?>

















<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Gallery</title>
    <link rel="stylesheet" href="../style.css">


</heaad>
<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>  
    <div class="section2">
        <div class="side-line"></div>
        <div class="header">Add Gallery</div>
        <div class="box">
            <form action="addgallery.php" method="post" enctype="multipart/form-data">
              
                <!-- Gallery Title -->
                <label>Gallery Title:</label>
                <input type="text" name="title">

                <!-- Add Date -->
                <label>Add Date:</label>
                <input type="datetime-local" name="date">
                  <!-- Gallery Image -->
                  <label>Gallery Image:</label>
                <input type="file" name="image">


                <!-- Submit Button -->
                <button class="submit-btn" name="submit">Add Gallery</button>
            </form>
        </div>
    </div>
</body>
</html>