<?php
include '../dbconnection.php'; // Database Connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

//--------------------Fetch Image Path------------------//
    $query = "SELECT image FROM programs WHERE program_id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

//-------------------Delete Image If Exist--------------//
    if (!empty($image) && file_exists("uploads/" . $image)) {
        unlink("uploads/" . $image); // Image delete from folder
    }

//------------- Database se record delete karna------------//
    $deleteQuery = "DELETE FROM programs WHERE program_id = ?";
    $stmt = $mysqli->prepare($deleteQuery);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Program Item Deleted Successfully!'); window.location.href='manageprogram.php';</script>";
    } else {
        echo "<script>alert('Error deleting record.'); window.location.href='manageprogram.php';</script>";
    }

    $stmt->close();
    $mysqli->close();
} else {
    echo "<script>alert('Invalid Request!'); window.location.href='managegallery.php';</script>";
}
?>
