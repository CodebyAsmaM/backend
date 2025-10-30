<?php
include '../../adminlogin_signup/sessioncheck.php';
include_once 'dbconnection.php';
//$stu_id = $_SESSION['userID'];

$id = $_SESSION['id'] ;
$old = trim($_POST['old_password'] ?? '');
$new = trim($_POST['new_password'] ?? '');
$username = trim($_POST['username'] ?? '');

$profileUpdated = false;

// Password update
if ($old && $new) {
    $res = $mysqli->prepare("SELECT pwd FROM admins WHERE adm_id = ?");
    $res->bind_param("i", $id);
    $res->execute();
    $result = $res->get_result();
    $row = $result->fetch_assoc();

    if (!$row || !password_verify($old, $row['pwd'])) {
        $_SESSION['error_msg'] = "Incorrect old password.";
        echo "incorrect password";
        header("Location: edit_p.php");
        exit;
    }

    if (strlen($new) < 8) {
        $_SESSION['error_msg'] = "New password must be at least 8 characters long.";
        echo "password must be atleast 8 ccharachter";
        header("Location: edit_p.php");
        exit;
    }

    $newHash = password_hash($new, PASSWORD_DEFAULT);
    $updatePwd = $mysqli->prepare("UPDATE admins SET pwd = ? WHERE adm_id = ?");
    $updatePwd->bind_param("si", $newHash, $id);
    $updatePwd->execute();
    $profileUpdated = true;
}

// Username update
if (!empty($username)) {
    $stmt = $mysqli->prepare("UPDATE admins SET a_name = ? WHERE adm_id = ?");
    $stmt->bind_param("si", $username, $id);
    if ($stmt->execute()) {
       $_SESSION['user'] = $username;
        $profileUpdated = true;
    }
}

// Feedback to user
if ($profileUpdated) {
    $_SESSION['success_msg'] = "Profile updated successfully.";
   echo "profile updated";
} else {
    echo "No changes occur";
    $_SESSION['error_msg'] = "No changes were made.";
}

header("Location: edit_p.php");
exit;
?>
