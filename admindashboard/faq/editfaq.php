<?php
include_once('../../adminlogin_signup/sessioncheck.php');
include '../dbconnection.php'; // Database Connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the SQL query
    $query = "SELECT * FROM faqs WHERE id = ?";

    // Prepare the statement
    $stmt = $mysqli->prepare($query);

    // Bind the parameter
    $stmt->bind_param("i", $id); // "i" stands for integer type

    // Execute the statement
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Fetch the row as an associative array
    $faq = $result->fetch_assoc();
}

if (isset($_POST['submit'])) {
    $title = $_POST['question'];
    $description = $_POST['answer'];

    // Prepare the SQL query
    $query = "UPDATE faqs SET question = ?, answer = ? WHERE id = ?";

    // Prepare the statement
    $stmt = $mysqli->prepare($query);

    // Bind parameters to the statement
    $stmt->bind_param("ssi", $title, $description, $id); // "ssi" stands for string, string, integer

    // Execute the statement
    $stmt->execute();

    // Redirect after successful update
    header("Location: managefaq.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit FAQ</title>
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
        <div class="header">Edit FAQ</div>

        <!-- Form -->
        <div class="box">
            <form method="POST">
                <!-- Question -->
                <label>Question:</label>
                <input type="text" name="question" value="<?php echo htmlspecialchars($faq['question']); ?>" placeholder="Enter question" required>

                <!-- Answer -->
                <label>Answer:</label>
                <textarea name="answer" rows="4" placeholder="Enter Answer" required><?php echo htmlspecialchars($faq['answer']); ?></textarea>

                <!-- Submit Button -->
                <button type="submit" name="submit" class="submit-btn">Update FAQ</button>
            </form>
        </div>
    </div>
</body>

</html>
