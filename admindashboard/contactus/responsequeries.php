<?php
include_once('../../adminlogin_signup/sessioncheck.php');
include '../dbconnection.php';
include 'phpmailer_smtp/smtp_mailer.php';  // ✅ Include SMTP Mailer

$email = $subject = $message = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Update status to Read
    $sql = "UPDATE contactus SET status = 'Read' WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Fetch the data
    $sql = "SELECT * FROM contactus WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];
        $subject = $row['subject'];
        $message = $row['message'];
    } else {
        echo "No data found for this ID.";
    }
}

// Handle Form Submission & Send Response Email
if (isset($_POST['send_response'])) {
    $admin_response = $_POST['response'];

    // Email subject & body
    $reply_subject = "Response to Your Query: " . $subject;
    $reply_message = "<p>Dear User,</p><p>" . nl2br($admin_response) . "</p><p>Regards,<br>Admin</p>";

    $status = smtp_mailer($email, $reply_subject, $reply_message);

    if ($status === 'Sent') {
        echo "<script>alert('Response sent successfully!');
       window.location.href = ('managequeries.php');</script>";
    } else {
        echo "<script>alert('Mail sending failed: $status');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response Query</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>

        .response {
            background-color: rgba(219, 217, 217, 0.86);
            width: 83%;
        }

        /* Submit Icon Button */
        .submit-btn {
            background-color: teal;
            color: white;
            padding: 12px 15px;
            border: none;
            cursor: pointer;
            float: right;
            margin-right: 40px;
            margin-top: 02px;
            margin-bottom: 40px;
            border-radius: 5px;

        }

        .submit-btn:hover {
            background-color: darkcyan;
        }

        .submit-btn i {
            color: white;
        }
        </style>
</head>

<body>
    <!-- Sidebar Include -->
    <?php include '../sidebar.php'; ?>
    <div class="section2">
        <!-- Black Vertical Line -->
        <div class="side-line"></div>

        <!-- Heading -->
        <div class="header">Response Query</div>
        <!-- Form -->
        <div class="box">
            <form method="POST">
                <!-- Program Name -->
                <label>From</label>
                <input type="text" value="<?php echo $email; ?>" readonly>

                <label>Subject</label>
                <input type="text" value="<?php echo $subject; ?>" readonly>

                <label>Message:</label>
                <textarea rows="4" readonly><?php echo $message; ?></textarea>

                <label>Response:</label>
                <input type="text" class="response" name="response"  placeholder="Write your response here..." required>

                <button class="submit-btn" type="submit" name='send_response'>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

</body>

</html>













