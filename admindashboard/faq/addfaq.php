<?php
include_once('../../adminlogin_signup/sessioncheck.php'); 
include '../dbconnection.php';

if (isset($_POST['submit'])) {
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    // Prepare the SQL query
    $query = "INSERT INTO faqs (question, answer) VALUES (?, ?)";
    
    // Prepare the statement
    $stmt = $mysqli->prepare($query);
    
    // Bind parameters to the statement
    $stmt->bind_param("ss", $question, $answer);
    
    // Execute the statement
    $stmt->execute();
    
    // Check if the insertion was successful
    if ($stmt->affected_rows > 0) {
        echo "FAQ added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Redirect to faq.php after successful insertion
    header("Location: managefaq.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add FAQ</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   
</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <!-- Heading -->
        <div class="header">Add FAQ</div>

        <!-- Form -->
        <div class="box">
            <form method="POST">
                <!-- Question -->
                <label>Question:</label>
                <input type="text" name="question" placeholder="Enter question" required>

                <!-- Answer -->
                <label>Answer:</label>
                <textarea name="answer" rows="4" placeholder="Enter Answer" required></textarea>

                <!-- Submit Button -->
                <button type="submit" name="submit" class="submit-btn">Add FAQ</button>
            </form>
        </div>
    </div>
</body>

</html>
