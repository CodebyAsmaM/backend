
<?php

include '../../adminlogin_signup/sessioncheck.php';
include_once 'dbconnection.php';
//include_once '../check_session.php';
//include_once '../dbconnection.php';
require '../phpmailer_smtp/test.php';
 // Generate and store OTP
function generateOTP($length = 6) {
        return rand(pow(10, $length - 1), pow(10, $length) - 1);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_otp'])) {
    $newEmail = $_POST['new_email'];
        // Check if email already exists
    $stmt = $mysqli->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $newEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode([
            "success" => false,
            "message" => "This email is already registered!"
        ]);
        exit;
    } 
    else{
            $_SESSION["otp"] = generateOTP();
    $_SESSION["pending_email"] = $newEmail;

    // Send Email
    $to = $newEmail;
    $subject = 'OTP for Email Change';
    $message = 'Your OTP for email change is: ' . $_SESSION["otp"];

    $sent = smtp_mailer($to, $subject, $message);
    echo json_encode([
        "success" => $sent,
        "message" => $sent ? "OTP has been sent successfully." : "Failed to send OTP."
    ]);
    exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    $enteredOtp = $_POST['otp'];

    if (isset($_SESSION['otp']) && $enteredOtp === strval($_SESSION['otp'])) {
        $_SESSION['email'] = $_SESSION['pending_email'];

        // update in DB
        $stmt = $mysqli->prepare("UPDATE admin SET email = ? WHERE id = ?");
        $stmt->bind_param("si", $_SESSION['email'], $_SESSION['id']);
        $stmt->execute();

        unset($_SESSION['otp'], $_SESSION['pending_email']);

        echo json_encode([
            "success" => true,
            "message" => "OTP verified. Email updated successfully!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid OTP!"
        ]);
    }
}

?>