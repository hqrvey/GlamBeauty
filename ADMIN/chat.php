<?php
include "connect.php";

$userID = $_GET['userID'];

$sql = "SELECT m.*, acc.firstName, acc.lastName
        FROM messages m
        INNER JOIN account acc ON m.id = acc.userID
        WHERE acc.userID = ?
        ORDER BY m.date_sent ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    if ($row['sender'] === 'user') {
        echo '<div class="bubble-wrap customer-wrap">
                <div class="bubble">'.$row['message'].'</div>
              </div>';
    } else {
        echo '<div class="bubble-wrap admin-wrap">
                <div class="bubble">'.$row['message'].'</div>
              </div>';
    }
}
?>