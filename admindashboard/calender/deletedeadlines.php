<?php
 include_once('../../adminlogin_signup/sessioncheck.php');
// Include the database connection
include '../dbconnection.php'; // Ensure $mysqli is available

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Safety: Ensure it's an integer

    // Prepare the SQL query to delete from academic_calendar
    $query = "DELETE FROM academic_calendar WHERE event_id = ?";

    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("i", $id); // Bind as integer
        $stmt->execute();
        $stmt->close();
    }

    // Redirect back to manage deadlines
    header("Location: managedeadlines.php");
    exit();
}
?>
