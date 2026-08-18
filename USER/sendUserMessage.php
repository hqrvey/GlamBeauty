<?php
require_once "includes/connection.php";
session_start();
header('Content-Type: application/json');

$userID = (int) $_SESSION['userID'];
$message = $_POST['message'];

$sender = "user";
$stmt = $conn->prepare("
    INSERT INTO messages (id, sender, message)
    VALUES (?, ?, ?)
");

$stmt->bind_param("iss", $userID, $sender, $message);
$stmt->execute();

echo json_encode([
    "message" => $message,
    "time" => date("Y-m-d H:i:s")
]);
?>