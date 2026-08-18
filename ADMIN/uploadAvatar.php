<?php
include "connect.php";

if (isset($_FILES['avatar'])) {

    $file = $_FILES['avatar'];

    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo "Invalid file type";
        exit;
    }

    // create uploads folder if not exists
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    // unique filename
    $fileName = time() . "_" . basename($file['name']);
    $targetPath = "uploads/" . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {

        // save path in DB
        $sql = "UPDATE adminprofile SET photo='$targetPath'";
        mysqli_query($conn, $sql);

        echo "Uploaded successfully";
    } else {
        echo "Upload failed";
    }
}
?>