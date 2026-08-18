<?php
    include "connect.php";

    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action'] ?? null;
    $order_ID = $data['orderID'] ?? null;

    $response = ["success" => false, "message" => "Invalid request"];

    if ($action && $order_ID) {
        if ($action === 'accept') {
            $updateStatus = mysqli_query($conn, "UPDATE ordereditems SET orderStatus = 'Completed' WHERE orderID = '$order_ID'");
        } elseif ($action === 'decline') {
            $updateStatus = mysqli_query($conn, "UPDATE ordereditems SET orderStatus = 'Cancelled' WHERE orderID = '$order_ID'");
        }

        if ($updateStatus) {
            $response = [
                "success" => true,
                "message" => "Order updated successfully",
                "action" => $action,
                "orderID" => $order_ID
            ];
        } else {
            $response = [
                "success" => false,
                "message" => "Database update failed: " . mysqli_error($conn)
            ];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
?>