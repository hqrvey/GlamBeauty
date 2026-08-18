<?php
    include "connect.php";

    $currPass = $_POST["currentPassword"];
    $newPass = $_POST["newPassword"];
    $confPass = $_POST["confPassword"];

    if ($newPass !== $confPass) {
        echo "Passwords do not match!";
        exit;
    }

    $sql = "SELECT password FROM adminprofile";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    if($row["password"] == $currPass){
        $update = "UPDATE adminprofile SET password = '$newPass'";
        mysqli_query($conn, $update);

        if (mysqli_query($conn, $update)) {
            echo "Successfully updated password!";
        } else {
            echo "SQL Error: " . mysqli_error($conn);
        }
    }
    else{
        echo "Input current password is incorrect!";
    }

?>