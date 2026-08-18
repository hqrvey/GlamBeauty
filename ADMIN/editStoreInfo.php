<?php
    include "connect.php";

    if (isset($_POST["saveStoreInfoBtn"])) {
        $storeName = $_POST["storeName"];
        $storeDesc = $_POST["storeDesc"];
        $storeEmail = $_POST["storeEmail"];
        $storePhone = $_POST["storePhone"];
        $storeAddress = $_POST["storeAddress"];

        $update = mysqli_query($conn, "UPDATE storeinfo SET 
                                        storeName = '$storeName',
                                        description = '$storeDesc',
                                        email = '$storeEmail',
                                        phoneNo = '$storePhone',
                                        address = '$storeAddress'");
    }

    header("refresh: 0; url=settings.php");
?>