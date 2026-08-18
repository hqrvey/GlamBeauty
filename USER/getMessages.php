<?php
require_once "includes/connection.php";
session_start();

$userID = $_SESSION['userID'];

$stmt = $conn->prepare("
    SELECT sender, message, date_sent
    FROM messages
    WHERE id = ?
    ORDER BY date_sent ASC
");

$stmt->bind_param("i", $userID);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>