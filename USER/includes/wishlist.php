<?php
session_start();
require_once "connection.php";

if (!isset($_SESSION['userID'])) {
    echo "login";
    exit;
}

$userID = (int) $_SESSION['userID'];
$productID = isset($_POST['productID']) ? (int) $_POST['productID'] : 0;

if ($productID <= 0) {
    echo "error";
    exit;
}

$checkSql = "SELECT wishID FROM wishlist WHERE userID = $userID AND productID = $productID LIMIT 1";
$checkResult = mysqli_query($conn, $checkSql);

if (mysqli_num_rows($checkResult) > 0) {
    $deleteSql = "DELETE FROM wishlist WHERE userID = $userID AND productID = $productID";
    if (mysqli_query($conn, $deleteSql)) {
        $_SESSION['toast_message'] = "Product removed from wishlist.";
        echo "removed";
        exit;
    }
    else {
        echo "error";
        exit;
    }
} else {
    $insertSql = "INSERT INTO wishlist (userID, productID) VALUES ($userID, $productID)";
    if (mysqli_query($conn, $insertSql)) {
        $_SESSION['toast_message'] = "Product added to wishlist.";
        echo "added";
        exit;
    } 
    else {
        echo "error";
        exit;
    }
}
?>