<?php
    include "connect.php";

    $data = json_decode(file_get_contents("php://input"), true);
    $userID = $data['userID'] ?? null;
    $addressID = $data['addressID'] ?? null;

    $response = ["success" => false, "message" => "Invalid request"];

    if ($userID) {
        $delete = mysqli_query($conn, "DELETE FROM credentials WHERE userID = '$userID'");
        $delete_address = mysqli_query($conn, "DELETE FROM address WHERE addressID = '$addressID'");
        if ($delete) {
            $response = ["success" => true, "message" => "Customer deleted"];
        } else {
            $response = ["success" => false, "message" => "Database error: " . mysqli_error($conn)];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
?>
