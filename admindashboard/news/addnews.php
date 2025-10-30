<?php
 include_once('../../adminlogin_signup/sessioncheck.php'); 
//------------------------ Database Connection------------------------//
include '../dbconnection.php';


//-----------------------------Handle Form Admssion-------------------//
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $description = $_POST['description'];

    // ----------------------------- Define Upload Directories ------------------------- //
    $admin_upload_dir = __DIR__ . "/uploads";
    $subpages_upload_dir = dirname(__DIR__, 2) . "/subpages/news/uploads";
    $homepage_upload_dir = dirname(__DIR__, 2) . "/homepage/uploads";


    // ------------------------------ Ensure All Directories Exist -------------------- //
    if (!is_dir($admin_upload_dir)) {
        mkdir($admin_upload_dir, 0777, true);
    }
    if (!is_dir($subpages_upload_dir)) {
        mkdir($subpages_upload_dir, 0777, true);
    }
    if (!is_dir($homepage_upload_dir)) {
        mkdir($homepage_upload_dir, 0777, true);
    }

    //------------------------------------ Handle Image Upload--------------------------------//
    $image_path = null; // Default value in case no image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = basename($_FILES['image']['name']);
        $image_path_admin = $admin_upload_dir . "/" . $image_name;
        $image_path_subpages = $subpages_upload_dir . "/" . $image_name;
        $image_path_homepage = $homepage_upload_dir . "/" . $image_name;



        //--------- Move the uploaded image to the admin directory and copy to subpage----------//
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_path_admin)) {
            copy($image_path_admin, $image_path_subpages);
            $image_path = "uploads/" . $image_name; // Store relative path in DB
            copy($image_path_admin, $image_path_homepage);
            $image_path = "uploads/" . $image_name; // Store relative path in DB
        } else {
            die("Image upload failed.");  // Exit if image upload fails
        }
    }

    //----------------------------- Insert new gallery record----------------------------//
    $query = $image_path
        ? "INSERT INTO news (title, image,date, description) VALUES ('$title', '$image_path','$date', '$description')"
        : "INSERT INTO news(title,date, description) VALUES ('$title', '$description','$date',)";

    if (mysqli_query($mysqli, $query)) {
        header("Location: managenews.php"); // Redirect after successful insertion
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
    <link rel="stylesheet" href="news.css">

    </heaad>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <div class="side-line"></div>
        <div class="header">Add News</div>
        <div class="box">
            <form action="addnews.php" method="post" enctype="multipart/form-data">

                <!-- Gallery Title -->
                <label>News Title:</label>
                <input type="text" name="title"><br><br>
                  <!-- Add Date -->
                <label>Add Date:</label>
                <input type="datetime-local" name="date">

                <!-- Description -->
                <label>Description:</label>
                <textarea name="description" required></textarea><br><br>

                <!-- Gallery Image -->
                <label>News Image:</label>
                <input type="file" name="image"><br><br>


                <!-- Submit Button -->
                <button class="submit-btn" name="submit">Add News</button>
            </form>
        </div>
    </div>
</body>

</html>