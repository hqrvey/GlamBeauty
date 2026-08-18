<?php
include "connect.php";
header('Content-Type: application/json');

$data = [];

$select_recent_orders = "
SELECT 
    o.orderID,
    CONCAT(acc.firstName, ' ', acc.lastName) AS customer_name,
    GROUP_CONCAT(DISTINCT p.productName SEPARATOR ', ') AS products,
    o.totalAmount,
    MAX(oi.orderStatus) AS orderStatus,
    o.orderDate,
    MAX(pay.payment_method) AS payment_method
FROM orders o
LEFT JOIN account acc ON o.userID = acc.userID
LEFT JOIN ordereditems oi ON o.orderID = oi.orderID
LEFT JOIN productvariant pv ON oi.variantID = pv.variantID
LEFT JOIN products p ON pv.productID = p.productID
LEFT JOIN payment pay ON pay.orderID = o.orderID 
GROUP BY o.orderID, acc.firstName, acc.lastName, o.totalAmount, o.orderDate
ORDER BY o.orderDate DESC
LIMIT 10
";

$result = mysqli_query($conn, $select_recent_orders);

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>