<?php
include "connect.php";

if (isset($_POST['userID']) && isset($_POST['message'])) {

    $userID = $_POST['userID'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("
        INSERT INTO messages (id, sender, message, date_sent)
        VALUES (?, 'admin', ?, NOW())
    ");

    $stmt->bind_param("is", $userID, $message);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>