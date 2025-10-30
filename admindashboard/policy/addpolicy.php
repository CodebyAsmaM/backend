<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php';

if (isset($_POST['submit'])) {
    $policyname = $_POST['policyname'];
    $description = $_POST['description'];

    // Prepare the SQL query
    $query = "INSERT INTO policies (policyname, description) VALUES (?, ?)";

    // Prepare the statement
    $stmt = $mysqli->prepare($query);

    // Bind parameters to the statement
    $stmt->bind_param("ss", $policyname, $description);

    // Execute the statement
    $stmt->execute();

    // Check if the insertion was successful
    if ($stmt->affected_rows > 0) {
        echo "Policy added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Redirect to managepolicy.php after successful insertion
    header("Location: managepolicy.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Policy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
  <style>
    

    </style>
</head>

<body>
<?php include '../sidebar.php'; ?>
     <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        
        <div class="header">Add Policy</div> 
        
        <!-- Form -->
        <div class="box">
            <form method="POST">
                <!-- Policy Name -->
                <label>Policy Name:</label>
                <input type="text" name="policyname" placeholder="Enter Policy Name" required>

                <!-- Description -->
                <label>Description:</label>
                <textarea name="description" rows="4" placeholder="Enter Description" required></textarea>

                <!-- Submit Button -->
                <button type="submit" name="submit" class="submit-btn">Add Policy</button>
            </form>
        </div>
    </div>

</body>

</html>
