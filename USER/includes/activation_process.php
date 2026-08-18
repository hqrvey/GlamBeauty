<?php
    session_start();
    require_once "connection.php";

    if (!isset($_GET["token"]) || empty($_GET["token"])) {
        die("Invalid activation link.");
    }

    $token = $_GET["token"];

    $result = $conn->query("SELECT * FROM credentials WHERE activation_hash = '$token'");

    if (!$result || mysqli_num_rows($result) == 0) {
        die("Invalid or expired activation link.");
    }

    $user = $result->fetch_assoc();

    $conn->query("UPDATE credentials SET activation_hash = NULL WHERE userID = " . $user["userID"]);

    header("Location: ../Login.php");
    exit();
?>