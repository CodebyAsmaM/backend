<?php
include 'dbconnection.php';  

if (isset($_POST['submit'])) { 
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Step 1: Get user by email only
    $stmt = $mysqli->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Step 2: Verify password
        if ($password === $row['password']) {
            echo "Login Successful";
            header("Location: ../admindashboard/program/manageprogram.php");
        } else {
            echo "<script>alert('Invalid Password');</script>";
        }
    } else {
        echo "<script>alert('Invalid Email');</script>";
    }

    $stmt->close();
}
?>






























<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <!-- FontAwesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="login-container">
        <div class="login-header">Login</div>
        <div class="padding">
            <form action="" method="POST" >
                <!-- Input Fields with Icons -->
                <div class="input-group">
                    <span class="icons"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" id="email" required class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="input-group">
                    <span class="icons"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="password" required minlength="6" class="form-control" placeholder="Enter your password" required>
                </div>

                <div class="text-start mb-3">
                    <a href="fpwd.php" class="forgot-password">Forgot password?</a>
                </div>
                <button type="submit" name="submit" class="btn-login">Login</button>
            </form>
        </div>
    </div>



</body>
</html>
