<?php
include '../dbconnection.php'; // Database Connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ✅ Image ka path fetch karna
    $query = "SELECT image FROM news WHERE id = ?";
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
    $deleteQuery = "DELETE FROM news WHERE id = ?";
    $stmt = $mysqli->prepare($deleteQuery);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('News Item Deleted Successfully!'); window.location.href='managenews.php';</script>";
    } else {
        echo "<script>alert('Error deleting record.'); window.location.href='managenews.php';</script>";
    }

    $stmt->close();
    $mysqli->close();
} else {
    echo "<script>alert('Invalid Request!'); window.location.href='managenews.php';</script>";
}
?>
