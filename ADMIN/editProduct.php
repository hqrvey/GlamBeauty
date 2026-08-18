<?php 
    include "connect.php";

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $productID = $_POST["productID"];
        $product_name = $_POST["productName"];
        $category     = $_POST["category"];
        $price        = $_POST["price"];
        $stock        = $_POST["stock"];
        $description  = $_POST["description"];

        // Decode variants safely — fallback to empty array if missing
        $variants = isset($_POST['variantsData']) ? json_decode($_POST['variantsData'], true) : [];
        if(!is_array($variants)) $variants = [];

        $variantIDs = isset($_POST['editVariantIDs']) ? json_decode($_POST['editVariantIDs'], true) : [];
        if(!is_array($variantIDs)) $variantIDs = [];

        // get categoryID
        $selectcat = mysqli_query($conn, "SELECT categoryID FROM productcategory WHERE categoryName = '$category'");
        $catRow = mysqli_fetch_assoc($selectcat);
        $categoryID = $catRow['categoryID'];

        mysqli_query($conn, "UPDATE products SET productName = '$product_name',
                                                productDesc = '$description',
                                                categoryID = $categoryID,
                                                price = $price
                                            WHERE productID = $productID");

        // Loop through IDs and match with variant data
        foreach ($variantIDs as $index => $variantID) {
            if (!isset($variants[$index])) continue; // skip if no matching data

            $name  = mysqli_real_escape_string($conn, $variants[$index]['name']);
            $color = mysqli_real_escape_string($conn, $variants[$index]['color']);

            $sql = "UPDATE productvariant 
                    SET color = '$name',
                        stock_quantity = $stock,
                        hexColor = '$color'
                    WHERE variantID = " . (int)$variantID;
            mysqli_query($conn, $sql);

            // Handle image upload for this variant
            $fileKey = "imgInput" . $index;
            if (!empty($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

                $targetPath = $targetDir . basename($_FILES[$fileKey]['name']);
                if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetPath)) {
                    $sqlImg = "UPDATE productimg 
                            SET path = '$targetPath' 
                            WHERE variantID = " . (int)$variantID;
                    mysqli_query($conn, $sqlImg);
                }
            }
        }
    }

    echo "Product updated successfully!";  
?>