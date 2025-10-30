<?php
function uploadPDF($file, $uploadDir = "uploads/") {
    $fileName = basename($file["name"]);
    $targetFile = $uploadDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $maxFileSize = 2 * 1024 * 1024; // 2MB limit

    // Sirf PDF allow
    if ($fileType != "pdf") {
        return ["success" => false, "error" => "Sirf PDF files allow hain!"];
    } 
    // File size check (Max 2MB)
    elseif ($file["size"] > $maxFileSize) {
        return ["success" => false, "error" => "File size zyada hai! Max 2MB allow hai."];
    } 
    // File Upload Process
    else {
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return ["success" => true, "path" => $uploadDir . $fileName];
        } else {
            return ["success" => false, "error" => "Upload failed! Phir try karein."];
        }
    }
}
?>
