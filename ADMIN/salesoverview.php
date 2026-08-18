<?php
    include "connect.php";
    header('Content-Type: application/json');


    $select = "SELECT DATE_FORMAT(orderDate, '%Y-%m') AS month,
                SUM(totalAmount) AS total_sales FROM orders
                WHERE orderDate >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY month
                ORDER BY month ASC";
    $result = mysqli_query($conn, $select);
    if (!$result) {
        http_response_code(500);
        echo json_encode(["error" => mysqli_error($conn)]);
        exit;
    }

    $data = [];

    while($row = mysqli_fetch_assoc($result)){
        array_push($data, $row);
    }

    echo json_encode($data);
?>