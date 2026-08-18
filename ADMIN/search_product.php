<?php
include "connect.php";

$input_search = $_GET['search'] ?? '';
$search = "%$input_search%";

$stmt = $conn->prepare("
    SELECT DISTINCT p.productID, p.productName, pc.categoryName, p.price, 
           pv.stock_quantity, pv.color, p.productStatus
    FROM products p
    JOIN productcategory pc ON p.categoryID = pc.categoryID
    JOIN productvariant pv ON pv.productID = p.productID
    WHERE p.productName LIKE ? OR pc.categoryName LIKE ?
    ORDER BY p.productName ASC
");

$stmt->bind_param("ss", $search, $search);
$stmt->execute();
$result = $stmt->get_result();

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
}

foreach($products as $product){
?>
<html>
<head>
    <link rel="stylesheet" href="product.css"></link>
</head>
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
</html>
<?php } ?>