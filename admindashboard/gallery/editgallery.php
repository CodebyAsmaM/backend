<?php include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';
// Check if we are editing an existing gallery (gallery ID passed via GET)
$gallery_id = isset($_GET['id']) ? $_GET['id'] : null;
$title = "";
$image = "";
$date = "";

// Fetch existing data for editing
if ($gallery_id) {
    $query = "SELECT * FROM gallery WHERE id = $gallery_id";
    $result = mysqli_query($mysqli, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $title = $row['title'];
        $image = $row['image_path'];
        $date = $row['created_at'];
    }
}

// Handle form submission for updating the gallery
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $date = $_POST['date'];
    
    // Handle image upload directly in the code
    $image = null;  // Default to null in case no image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        
        // Try to move the uploaded file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $_FILES['image']['name']; // Set image path if upload successful
        } else {
            echo "Error uploading image.";
        }
    }

    // Update existing gallery record if gallery ID exists
    if ($gallery_id) {
        $query = $image 
            ? "UPDATE gallery SET title='$title', image_path='$image', created_at='$date' WHERE id=$gallery_id"
            : "UPDATE gallery SET title='$title', created_at='$date' WHERE id=$gallery_id";

        if (mysqli_query($mysqli, $query)) {
            header("Location: managegallery.php"); // Redirect after successful update
            exit();
        } else {
            echo "Error: " . mysqli_error($mysqli);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gallery</title>
   <link rel="stylesheet" href="../style.css">
   <!-- <link rel="stylesheet" href="gallery.css"> -->
</head>
<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>  
    <div class="section2">
        <div class="side-line"></div>
        <div class="header">Edit Gallery</div>
        <div class="box">
            <form action="editgallery.php?id=<?php echo $gallery_id; ?>" method="post" enctype="multipart/form-data">
               

                <!-- Gallery Title -->
                <label>Gallery Title:</label>
                <input type="text" name="title" value="<?php echo $title; ?>">

                <!-- Add Date -->
                <label>Add Date:</label>
                <input type="datetime-local" name="date" value="<?php echo $date; ?>">

                 <!-- Gallery Image (Existing Image) -->
                 <label>Gallery Image:</label>
                <?php if ($image) { ?>
                    <img src="<?php echo $image; ?>" width="100">
                <?php } ?>
                <input type="file" name="image">

                <!-- Submit Button -->
                <button class="submit-btn" name="submit">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>