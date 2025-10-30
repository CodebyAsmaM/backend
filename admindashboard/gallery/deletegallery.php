<?php
include '../dbconnection.php'; // Database Connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ✅ Image ka path fetch karna
    $query = "SELECT image_path FROM gallery WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

    // ✅ Agar image mojood ho to delete kare
    if (!empty($image) && file_exists("uploads/" . $image)) {
        unlink("uploads/" . $image); // ✅ Image delete from folder
    }

    // ✅ Database se record delete karna
    $deleteQuery = "DELETE FROM gallery WHERE id = ?";
    $stmt = $mysqli->prepare($deleteQuery);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Gallery Item Deleted Successfully!'); window.location.href='managegallery.php';</script>";
    } else {
        echo "<script>alert('Error deleting record.'); window.location.href='managegallery.php';</script>";
    }

    $stmt->close();
    $mysqli->close();
} else {
    echo "<script>alert('Invalid Request!'); window.location.href='managegallery.php';</script>";
}
?>
