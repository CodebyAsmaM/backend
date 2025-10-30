<?php include_once('../../adminlogin_signup/sessioncheck.php'); ?>
<?php include '../dbconnection.php';

// Check if we are editing an existing gallery (gallery ID passed via GET)
$news_id = isset($_POST['id']) ? $_POST['id'] : (isset($_GET['id']) ? $_GET['id'] : null);
//$news_id = isset($_GET['id']) ? $_GET['id'] : null;

$title = "";
$image = "";
$date = "";
$description = "";

// Fetch existing data for editing
if ($news_id) {
    $query = "SELECT * FROM news WHERE id = $news_id";
    $result = mysqli_query($mysqli, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $title = $row['title'];
        $image = $row['image'];
        $date = $row['date'];
        $description = $row['description'];
    }
}

// Handle form submission for updating the gallery
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    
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
    if ($news_id) {
        $query = $image 
            ? "UPDATE news SET title='$title', image='$image',  date='$date' WHERE id=$news_id"
            : "UPDATE news SET title='$title', description='$description' ,date='$date' WHERE id=$news_id";

        if (mysqli_query($mysqli, $query)) {
            header("Location: managenews.php"); // Redirect after successful update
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
    <title>Edit News</title>
   <link rel="stylesheet" href="../style.css">
 
</head>
<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>  
    <div class="section2">
        <div class="side-line"></div>
        <div class="header">Edit News</div>
        <div class="box">
            <form action="editnews.php?id=<?php echo $news_id; ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $id; ?>">

               

                <!-- NEWS Title -->
                <label>News Title:</label>
                <input type="text" name="title" value="<?php echo $title; ?>"><br><br>

                <!-- --------------------- Program Description --------------------- -->
                <label>Description:</label>
                <textarea rows="4" placeholder="Enter Program Description" name="description" required><?php echo htmlspecialchars($description); ?></textarea>
                      <!-- Add Date -->
                <label>Add Date:</label>
                <input type="datetime-local" name="date" value="<?php echo date('Y-m-d\TH:i', strtotime($date)); ?>">
                   <!-- ------------------------ Program Image Upload ------------------ -->
                   <label>Program Image:</label>
                <?php if ($image): ?>
                    <img src="<?php echo $image; ?>" alt="Current Image" width="100"><br>
                <?php endif; ?>
                <input type="file" name="image"><br>

                <!-- Submit Button -->
                <button class="submit-btn" name="submit">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>