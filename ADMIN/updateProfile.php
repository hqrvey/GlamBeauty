<?php
include "connect.php";

$firstName = $_POST['firstName'];
$lastName  = $_POST['lastName'];
$email     = $_POST['email'];
$phoneNo   = $_POST['phoneNo'];
$username = !empty($_POST['username']) ? $_POST['username'] : $row['username'];

$photoQueryPart = "";

if (empty($_POST['username'])) {
    echo "Username cannot be empty";
    exit;
}

if (!empty($_FILES['avatar']['name'])) {

    $file = $_FILES['avatar'];

    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo "Invalid image type";
        exit;
    }

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $fileName = time() . "_" . basename($file['name']);
    $targetPath = "uploads/" . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // include photo in update
        $photoQueryPart = ", photo='$targetPath'";
    } else {
        echo "Image upload failed";
        exit;
    }
}

$sql = "UPDATE adminprofile SET 
            firstName='$firstName',
            lastName='$lastName',
            email='$email',
            phoneNo='$phoneNo',
            username='$username'
            $photoQueryPart";

if (mysqli_query($conn, $sql)) {
    echo "Rows affected: " . mysqli_affected_rows($conn);
} else {
    echo "SQL Error: " . mysqli_error($conn);
}
?>