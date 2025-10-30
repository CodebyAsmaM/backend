<?php
// Include the database connection
include '../dbconnection.php';  // Ensure $mysqli is available

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the SQL query to delete the FAQ
    $query = "DELETE FROM policies WHERE id = ?";

    // Prepare the statement
    $stmt = $mysqli->prepare($query);

    // Bind the parameter (id is an integer)
    $stmt->bind_param("i", $id); // "i" stands for integer type

    // Execute the statement
    $stmt->execute();

    // Redirect to managefaq page after deletion
    header("Location: managepolicy.php");
    exit();
}
?>
