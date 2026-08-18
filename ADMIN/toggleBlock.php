<?php
include "connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$userID = $data['userID'];
$action = $data['action'];

$status = ($action === "block") ? "blocked" : "active";

$sql = "UPDATE account SET isBlocked = ? WHERE userID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $userID);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}
?>