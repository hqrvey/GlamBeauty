<?php
include "connect.php";

$selected_filter = $_GET["filter"] ?? 'all';

if ($selected_filter == "all") {
    $select_products = "SELECT p.productID, p.productName, pc.categoryName, p.price, 
                                                        pv.stock_quantity, pv.color, p.productStatus
                                                    FROM products p
                                                    JOIN productcategory pc ON p.categoryID = pc.categoryID
                                                    JOIN productvariant pv ON pv.productID = p.productID
                                                    ORDER BY p.productName ASC";
} else {
    $select_products = "SELECT p.productID, p.productName, pc.categoryName, p.price, 
                                                        pv.stock_quantity, pv.color, p.productStatus
                                                    FROM products p
                                                    JOIN productcategory pc ON p.categoryID = pc.categoryID
                                                    JOIN productvariant pv ON pv.productID = p.productID
                                                    WHERE p.productStatus = '$selected_filter'
                                                    ORDER BY p.productName ASC";
}

$result = mysqli_query($conn, $select_products);
$products = [];

while($row = $result->fetch_assoc()){
    $prodID = $row["productID"];

    if(!isset($products[$prodID])){
        $products[$prodID] = [
            'productName' => $row["productName"],
            'categoryName' => $row["categoryName"],
            'price' => $row["price"],
            'total_stock' => 0,
            'variants' => [],
            'productStatus' => $row["productStatus"]
        ];
    }

    $products[$prodID]['variants'][] = [
        'color' => $row['color'],
        'stock' => $row['stock_quantity']
    ];

    $products[$prodID]['total_stock'] += $row['stock_quantity'];

    echo "<table>";
    echo "<tr><th>Product</th><th>Category</th><th>Price</th><th>Total Stock</th><th>Status</th></tr>";

    foreach ($products as $prodID => $prod) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($prod['productName']) . "</td>";
        echo "<td>" . htmlspecialchars($prod['categoryName']) . "</td>";
        echo "<td>" . number_format($prod['price'], 2) . "</td>";
        echo "<td>" . $prod['total_stock'] . "</td>";
        echo "<td>" . htmlspecialchars($prod['productStatus']) . "</td>";
        echo "</tr>";

        // show variants under each product
        echo "<tr><td colspan='5'>";
        foreach ($prod['variants'] as $variant) {
            echo "Color: " . htmlspecialchars($variant['color']) . 
                " | Stock: " . $variant['stock'] . "<br>";
        }
        echo "</td></tr>";
    }
    echo "</table>";

}

/*foreach($products as $product){
?>
    <tr>
        <td class="td-name"><?php echo $product["productName"] ?></td>
        <td ><?php echo $product["categoryName"] ?></td>
        <td class="td-price"><?php echo $product["price"] ?></td>
        <td>
            <div class="stock-wrap">
                <span class="stock-num stock-ok"><?php echo $product["total_stock"] ?></span>
                    <div class="stock-bar">
                        <div class="stock-fill" style="width:100%;background:#3a7d11"></div>
                    </div>
                </div>
            </td>
        <td>
            <div class="variant-pills">
                <?php foreach($product['variants'] as $variant){?>
                    <span class="vpill" id="variants"><?php echo $variant["color"] ?></span>
                <?php } ?>
            </div>
        </td>
        <td><span class="status-badge badge-active"><?php echo $product["productStatus"] ?></span></td>
        <td>
            <div class="row-actions">
                <!-- UPDATED: added product name + variants array -->
                <button class="btn-row-edit" onclick="openForm('edit', 'Velvet Matte Lipstick', [
                    {name:'Red', color:'#e53935'}, {name:'Nude', color:'#c8956c'}, {name:'Berry', color:'#8e3b7a'}
                    ])" title="Edit"><i class="fa-solid fa-pen"></i> Edit</button>
                <button class="btn-row-delete" onclick="openDeleteModal('Velvet Matte Lipstick')"
                    title="Delete"><i class="fa-solid fa-trash"></i> Delete</button>
            </div>
        </td>
    </tr>
<?php } ?>*/