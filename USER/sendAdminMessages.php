<?php
session_start();
require_once "includes/connection.php";

$userID = (int) $_SESSION['userID'];
$message = $_POST['message'] ?? '';

header('Content-Type: application/json');

if (!$userID || !$message) {
    echo json_encode([
        "success" => false,
        "error" => "Missing userID or message"
    ]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO messages (id, sender, message)
    VALUES (?, 'bot', ?)
");

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "error" => $conn->error
    ]);
    exit;
}

$stmt->bind_param("is", $userID, $message);

if (!$stmt->execute()) {
    echo json_encode([
        "success" => false,
        "error" => $stmt->error
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => $message
]);
?>