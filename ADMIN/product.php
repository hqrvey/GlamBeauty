<?php
    include "connect.php";

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/product.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <style>
        .modal-box {
        background: #fff;
        border-radius: 12px;
        padding: 28px 24px;
        width: 300px;
        text-align: center;
        }

        .modal-icon {
        font-size: 32px;
        margin-bottom: 12px;
        }

        .modal-title {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 600;
        color: #111;
        }

        .modal-message {
        margin: 0 0 20px;
        font-size: 14px;
        color: #666;
        line-height: 1.5;
        }

        .modal-actions {
        display: flex;
        gap: 10px;
        }

        .btn-cancel,
        .btn-logout {
        flex: 1;
        padding: 10px 0;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        }

        .btn-cancel {
        background: #f5f5f5;
        border: 1px solid #ddd;
        color: #333;
        }

        .btn-logout {
        background: #e53935;
        border: none;
        color: #fff;
        font-weight: 500;
        }

        .btn-cancel:hover {
        background: #ebebeb;
        }

        .btn-logout:hover {
        background: #c62828;
        }

        .modal-overlay {
            display: none; /* hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background: rgba(0,0,0,0.5);

            display: none;
            justify-content: center;
            align-items: center;
        }

        .status-th{
            position: relative;
            left: 0px;
        }

        .actions-th{
            position: relative;
            left: 0px;
        }
    </style>

</head>

<body>

    <div class="sidebar" id="sidebar">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="active-link"><i class="fa-solid fa-box"></i> Products</a>
        <a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="customer.php"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="message.php"><i class="fa-solid fa-comments"></i> Messages</a>
        <a href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
    </div>

    <div class="top-nav">
        <button class="menu-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
        
            <div class="admin-profile" id="profileWrapper" onclick="toggleDropdown('profileDropdown','profileWrapper')">
                <img src="<?php echo $admin["photo"]; ?>" alt="Profile">
                <span><?php echo $admin["firstName"] . " " . $admin["lastName"]; ?></span>
                <div class="profile-dropdown" id="profileDropdown">
                    <a href="adminprofile.php"><i class="fa-solid fa-user"></i> My Profile</a>
                    <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
                    <a href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container" id="container">
        <h2>Product Management</h2>

        <div class="table-card">
            <div class="table-toolbar">
                <div class="table-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="searchInput" id="searchInput" placeholder="Search by name or category..." oninput="searchProducts()">

                    <?php
                        include "connect.php";
                        
                        $input_search = $_GET['search'] ?? '';
                        
                        if(!empty($input_search)){
                            $search = "%$input_search%";

                            $stmt = $conn->prepare("
                                SELECT p.productID, p.productName, pc.categoryName, p.price, 
                                    pv.stock_quantity, pv.color, pv.hexColor, 
                                    p.productStatus, p.productDesc,
                                    pi.path
                                FROM products p
                                JOIN productcategory pc ON p.categoryID = pc.categoryID
                                LEFT JOIN productvariant pv ON pv.productID = p.productID
                                LEFT JOIN productimg pi ON pi.variantID = pv.variantID
                                ORDER BY p.productName ASC;
                            ");

                            $stmt->bind_param("ss", $search, $search);
                            $stmt->execute();
                            $result = $stmt->get_result();
                        }
                        else{
                            $result = mysqli_query($conn, "
                                SELECT p.productID, p.productName, pc.categoryName, p.price, 
                                    pv.stock_quantity, pv.color, pv.hexColor, 
                                    p.productStatus, p.productDesc,
                                    pi.path
                                FROM products p
                                JOIN productcategory pc ON p.categoryID = pc.categoryID
                                LEFT JOIN productvariant pv ON pv.productID = p.productID
                                LEFT JOIN productimg pi ON pi.variantID = pv.variantID
                                ORDER BY p.productName ASC;
                            ");
                        }    
                    ?>
                </div>
                <div class="toolbar-right">
                    <select id="filter_status" name="filter_status" class="filter-select" onchange="filterProducts(this.value)">
                        <option value="all">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Out of Stock">Out of Stock</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                    
                    <button class="btn-add-product" onclick="openForm('add')">
                        <i class="fa-solid fa-plus"></i> Add Product
                    </button>
                </div>
            </div>

              <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><span>Product Name</span></th>
                            <th><span>Category</span></th>
                            <th><span>Price</span></th>
                            <th><span>Stock</span></th>
                            <th>Variants</th>
                            <th class="status-th"><span>Status</span></th>
                            <th class="actions-th">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productTable">
                        <?php
                            $products = [];

                            while($row = mysqli_fetch_assoc($result)){
                                $prodID = $row["productID"];

                                if(!isset($products[$prodID])){
                                    $products[$prodID] = [
                                        'productID' => $row["productID"],
                                        'productName' => $row["productName"],
                                        'productDesc' => $row["productDesc"],
                                        'categoryName' => $row["categoryName"],
                                        'price' => $row["price"],
                                        'total_stock' => 0,
                                        'variants' => [],
                                        'photos' => [],
                                        'productStatus' => $row["productStatus"]
                                    ];
                                }

                                if(!isset($products[$prodID]['variants'][$row['color']])){
                                    $products[$prodID]['variants'][$row['color']] = [
                                        'color' => $row['color'],
                                        'hexColor' => $row['hexColor'],
                                        'stock' => 0
                                    ];
                                }

                                if (!empty($row['path'])) {
                                    $path = str_replace("\\", "/", $row['path']);
                                    if (!in_array($path, array_column($products[$prodID]['photos'], 'path'))) {
                                        $products[$prodID]['photos'][] = ['path' => $path];
                                    }
                                }

                                $products[$prodID]['variants'][$row['color']]['stock'] += $row['stock_quantity'];
                                $products[$prodID]['total_stock'] += $row['stock_quantity'];
                            }

                            foreach($products as $product){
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
                                    <button class="btn-row-edit"
                                        onclick='openForm(
                                            "edit",
                                            "<?php echo $product["productID"]; ?>",
                                            "<?php echo htmlspecialchars($product["productName"], ENT_QUOTES); ?>",
                                            "<?php echo htmlspecialchars($product["categoryName"], ENT_QUOTES); ?>",
                                            "<?php echo $product["price"]; ?>",
                                            "<?php echo $product["total_stock"]; ?>",
                                            "<?php echo htmlspecialchars($product["productDesc"], ENT_QUOTES); ?>",
                                            <?php echo json_encode($products[$prodID]["photos"]); ?>,
                                            <?php echo json_encode(array_values($products[$prodID]["variants"])); ?>

                                        )'
                                        title="Edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </button>

                                    
                                    <button class="btn-row-delete"  onclick="deleteProduct(this, <?php echo $product['productID']; ?>)" 
                                    title="Delete"><i class="fa-solid fa-trash"></i> Delete</button>
                                                                        
                                </div>
                            </td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="drawer-overlay" id="drawerOverlay" onclick="closeForm()"></div>

        <div class="form-panel" id="formPanel">
            <div class="form-panel-header">
                <div>
                    <h3 id="formTitle">Add Product</h3>
                    <span class="form-badge" id="formBadge">New product</span>
                </div>
                <button class="close-form-btn" onclick="closeForm()">
                    <i class="fa-solid fa-xmark"></i> Close
                </button>
            </div>

            <form onsubmit="handleSave(event)">
                <input type="hidden" id="inputMode">
                <input type="hidden" id="editProductID">
                <div class="form-section">
                    <div class="form-section-title"><i class="fa-solid fa-tag"></i> Basic Information</div>
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" id="productName" placeholder="e.g. Velvet Matte Lipstick">
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Category</label>
                            <select id="category">
                                <option value="">-- Choose --</option>
                                <option value="Lips">Lips</option>
                                <option value="Cheeks">Cheeks</option>
                                <option value="Face">Face</option>
                                <option value="Eyes">Eyes</option>
                                <option value="Brows">Brows</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Price (₱)</label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix">₱</span>
                                <input type="number" id="price" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" id="stock" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea rows="3" id="description" placeholder="Describe this product..."></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title"><i class="fa-solid fa-images"></i> Product Images</div>
                    <div class="image-wrapper">
                        <div class="image-box" id="imgBox0" onclick="triggerUpload(0)">
                            <div class="img-box-inner" id="imgInner0">
                                <i class="fa-solid fa-image"></i>
                                <span class="img-box-label">Main Photo</span>
                                <span class="img-box-sub">Click to upload</span>
                            </div>
                            <img id="preview0" class="img-preview">
                            <span class="main-badge">Main</span>
                            <button type="button" class="img-remove-btn" onclick="removeImage(event,0)"><i
                                    class="fa-solid fa-xmark"></i></button>
                            <input type="file" id="imgInput0" hidden accept="image/*" onchange="previewImage(event,0)">
                        </div>
                        <div class="image-box" id="imgBox1" onclick="triggerUpload(1)">
                            <div class="img-box-inner" id="imgInner1">
                                <i class="fa-solid fa-image"></i>
                                <span class="img-box-label">Photo 2</span>
                                <span class="img-box-sub">Click to upload</span>
                            </div>
                            <img id="preview1" class="img-preview">
                            <button type="button" class="img-remove-btn" onclick="removeImage(event,1)"><i
                                    class="fa-solid fa-xmark"></i></button>
                            <input type="file" id="imgInput1" hidden accept="image/*" onchange="previewImage(event,1)">
                        </div>
                        <div class="image-box" id="imgBox2" onclick="triggerUpload(2)">
                            <div class="img-box-inner" id="imgInner2">
                                <i class="fa-solid fa-image"></i>
                                <span class="img-box-label">Photo 3</span>
                                <span class="img-box-sub">Click to upload</span>
                            </div>
                            <img id="preview2" class="img-preview">
                            <button type="button" class="img-remove-btn" onclick="removeImage(event,2)"><i
                                    class="fa-solid fa-xmark"></i></button>
                            <input type="file" id="imgInput2" hidden accept="image/*" onchange="previewImage(event,2)">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title"><i class="fa-solid fa-palette"></i> Shades / Variants</div>
                    <div class="variants-wrap" id="variantsWrap"></div>
                    <div class="variant-input-row">
                        <input type="text" id="variantInput" placeholder="Add a shade or variant...">
                        <div class="color-picker-wrap">
                            <div class="color-swatch" id="colorSwatch" onclick="togglePicker()"></div>
                            <div class="picker-panel" id="picker-panel">
                                <input type="color" id="color-input" value="#E91E8C" oninput="applyColor(this.value)">
                                <span id="hex-display">#E91E8C</span>
                            </div>
                        </div>
                        <button type="button" class="btn-add-variant" onclick="addVariant()">
                            <i class="fa-solid fa-plus"></i> Add
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn" id="submitBtn">
                    <i class="fa-solid fa-floppy-disk"></i> Save Product
                </button>

            </form>
        </div>
    </div>

    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <div class="modal-icon"><i class="fa-solid fa-lock"></i></div>
            <h3 class="modal-title">Log out?</h3>
            <p class="modal-message">Are you sure you want to log out of your account?</p>
            <div class="modal-actions">
                <button class="btn-cancel" id="cancelLogout">Cancel</button>
                <button class="btn-logout" id="confirmLogout">Log Out</button>
            </div>
        </div>
    </div>


    <script src="js/product.js"></script>
    <script src="js/notifs.js"></script>
    <script>
        function deleteProduct(btn, productID) {
            if (confirm("Are you sure you want to delete this product?")) {
                fetch("deleteProduct.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ productID: productID })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Optionally refresh after a short delay
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    } else {
                        alert("Failed to delete: " + data.message);
                    }
                })
                .catch(err => console.error("Error:", err));
            }
        }
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const logoutModal = document.getElementById('logoutModal');
        const logoutBtn = document.getElementById('logoutBtn');
        const cancelLogout = document.getElementById('cancelLogout');
        const confirmLogout = document.getElementById('confirmLogout');

        // OPEN MODAL
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            logoutModal.style.display = "flex";
        });

        // CLOSE MODAL
        cancelLogout.addEventListener('click', () => {
            logoutModal.style.display = "none";
        });

        // CONFIRM LOGOUT
        confirmLogout.addEventListener('click', () => {
            window.location.href = "../user/HomePage.php";
        });
    });
    </script>
</body>

</html>