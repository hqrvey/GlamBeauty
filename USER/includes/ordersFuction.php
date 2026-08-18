<?php
require_once "connection.php";
  session_start();

  $userID = $_SESSION['userID'];

if (isset($_POST['placeOrder'])) {

    if (!isset($_SESSION['userID'])) {
        die("Please log in first.");
    }

    if (empty($_POST['selectedItems'])) {
        die("No items selected.");
    }

    $userID = (int) $_SESSION['userID'];
    $selectedItems = implode(",", array_map('intval', $_POST['selectedItems']));

    $cartSql = "SELECT
                    c.cart_itemID,
                    c.variantID,
                    c.quantity,
                    p.price
                FROM cart c
                INNER JOIN productvariant pv ON c.variantID = pv.variantID
                INNER JOIN products p ON pv.productID = p.productID
                WHERE c.userID = $userID
                AND c.cart_itemID IN ($selectedItems)";

    $cartResult = mysqli_query($conn, $cartSql);

    if (mysqli_num_rows($cartResult) == 0) {
        die("No valid cart items found.");
    }

    $items = [];
    $totalAmount = 0;

    while ($row = mysqli_fetch_assoc($cartResult)) {
        $items[] = $row;
        $totalAmount += $row['quantity'] * $row['price'];
    }

    $orderSql = "INSERT INTO orders (userID, totalAmount, orderStatus, orderDate)
                 VALUES ($userID, $totalAmount, 'Pending', NOW())";
    mysqli_query($conn, $orderSql);

    $orderID = mysqli_insert_id($conn);

    foreach ($items as $item) {
        $variantID = $item['variantID'];
        $quantity = $item['quantity'];
        $priceEach = $item['price'];

        $orderedItemSql = "INSERT INTO ordereditems (orderID, variantID, quantity, price_each)
                           VALUES ($orderID, $variantID, $quantity, $priceEach)";
        mysqli_query($conn, $orderedItemSql);
    }

    $deleteCartSql = "DELETE FROM cart
                      WHERE userID = $userID
                      AND cart_itemID IN ($selectedItems)";
    mysqli_query($conn, $deleteCartSql);

    echo "<script>alert('Checkout successful!'); window.location.href='Bag.php';</script>";
    exit;
}

?>