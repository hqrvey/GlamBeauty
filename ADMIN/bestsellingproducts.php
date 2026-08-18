<?php
    include "connect.php";
    header('Content-Type: application/json');


    $select = "SELECT p.productName, SUM(o.quantity) AS total_sales
                FROM products p
                JOIN productvariant pv ON pv.productID = p.productID
                JOIN ordereditems o ON o.variantID = pv.variantID
                GROUP BY p.productName
                ORDER BY total_sales DESC
                LIMIT 5";
    $result = mysqli_query($conn, $select);
    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        array_push($data, $row);
    }
    
    echo json_encode($data);
?>