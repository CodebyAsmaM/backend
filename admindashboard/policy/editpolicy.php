<?php
include '../../adminlogin_signup/sessioncheck.php';
include '../dbconnection.php'; // Database Connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the SQL query
    $query = "SELECT * FROM policies WHERE id = ?";

    // Prepare the statement
    $stmt = $mysqli->prepare($query);

    // Bind the parameter
    $stmt->bind_param("i", $id); // "i" stands for integer type

    // Execute the statement
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Fetch the row as an associative array
    $policy = $result->fetch_assoc();
}

if (isset($_POST['submit'])) {
    $policyname = $_POST['policyname'];
    $description = $_POST['description'];

    // Prepare the SQL query
    $query = "UPDATE policies SET policyname = ?, description = ? WHERE id = ?";

    // Prepare the statement
    $stmt = $mysqli->prepare($query);

    // Bind parameters to the statement
    $stmt->bind_param("ssi", $policyname, $description, $id); // "ssi" stands for string, string, integer

    // Execute the statement
    $stmt->execute();

    // Redirect after successful update
    header("Location: managepolicy.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Policy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    
   
</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <!-- Heading -->
        <div class="header">Edit Policy</div>

        <!-- Form -->
        <div class="box">
            <form method="POST">
                <!-- Policy Name -->
                <label>Policy Name:</label>
                <input type="text" name="policyname" value="<?php echo htmlspecialchars($policy['policyname']); ?>" placeholder="Enter Policy Name" required>

                <!-- Description -->
                <label>Description:</label>
                <textarea name="description" rows="4" placeholder="Enter Description" required><?php echo htmlspecialchars($policy['description']); ?></textarea>

                <!-- Submit Button -->
                <button type="submit" name="submit" class="submit-btn">Update Policy</button>
            </form>
        </div>
    </div>
</body>

</html>
