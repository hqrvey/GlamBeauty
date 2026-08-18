<?php
include "connect.php";

    if($_SERVER["REQUEST_METHOD"] === "POST"){

        $product_name = $_POST["productName"];
        $category     = $_POST["category"];
        $price        = $_POST["price"];
        $stock        = $_POST["stock"];
        $description  = $_POST["description"];
        $date_created = new DateTime();
        $date_created = $date_created->format('Y-m-d H:i:s');

        $variants = isset($_POST['variantsData']) ? json_decode($_POST['variantsData'], true) : [];
        if(!is_array($variants)) $variants = [];

        $selectcat = mysqli_query($conn, "SELECT categoryID FROM productcategory WHERE categoryName = '$category'");
        $catRow = mysqli_fetch_assoc($selectcat);
        $categoryID = $catRow['categoryID'];

        mysqli_query($conn, "INSERT INTO products(productName, productDesc, categoryID, price, productStatus, date_created)
            VALUES ('$product_name', '$description', '$categoryID', '$price', 'Active', '$date_created')");

        $productID = mysqli_insert_id($conn);

        foreach ($variants as $index => $variant) {
            $name  = $variant['name'];
            $color = $variant['color'];

            $sql = "INSERT INTO productvariant (productID, color, stock_quantity, hexColor)
                    VALUES ('$productID', '$name', '$stock', '$color')";
            mysqli_query($conn, $sql);

            $variantID = mysqli_insert_id($conn);

            $fileKey = "imgInput" . $index;
            if (!empty($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                $targetDir = "../PRODUCT_IMAGES/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $targetPath = $targetDir . basename($_FILES[$fileKey]['name']);

                if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetPath)) {
                    $sqlImg = "INSERT INTO productimg (variantID, path)
                            VALUES ('$variantID', '$targetPath')";
                    mysqli_query($conn, $sqlImg);
                }
            }
        }

        echo "Product added successfully!";
    }
?>