<?php
    include "connect.php";
    header('Content-Type: application/json');


    $select = "SELECT oi.orderStatus, COUNT(*) AS total
                FROM orders o
                LEFT JOIN ordereditems oi ON oi.orderID = o.orderID
                GROUP BY oi.orderStatus";

    $result = mysqli_query($conn, $select);
    $data = [];

    while($row = mysqli_fetch_assoc($result)){
        array_push($data, $row);
    }
    
    echo json_encode($data);
?>