<?php
    include "connect.php";

    $data = json_decode(file_get_contents("php://input"), true);
    $productID = intval($data['productID'] ?? 0);

    $response = ["success" => false, "message" => "Invalid request"];

    if ($productID > 0) {
        $delete_variant = mysqli_query($conn, "DELETE FROM productvariant WHERE productID = '$productID'");
        $delete = mysqli_query($conn, "DELETE FROM products WHERE productID = '$productID'");
        
        if ($delete) {
            $response = ["success" => true, "message" => "Product deleted"];
        } else {
            $response = ["success" => false, "message" => "Database error: " . mysqli_error($conn)];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
?>
