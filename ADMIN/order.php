<?php
    include "connect.php";

    $select_orders = "SELECT 
                        o.orderID,

                        COALESCE(
                            CONCAT(a.firstName, ' ', a.lastName),
                            go.fullName
                        ) AS customerName,

                        GROUP_CONCAT(CONCAT(p.productName, ' x', oi.quantity) SEPARATOR '<br>') AS products, 

                        GROUP_CONCAT(pv.color SEPARATOR '<br>') AS color,

                        SUM(oi.quantity) AS quantity,

                        o.totalAmount,

                        oi.orderStatus,

                        o.userID

                    FROM orders o

                    LEFT JOIN account a ON o.userID = a.userID
                    LEFT JOIN guestorders go ON o.orderID = go.orderID

                    JOIN ordereditems oi ON oi.orderID = o.orderID
                    JOIN productvariant pv ON pv.variantID = oi.variantID
                    JOIN products p ON p.productID = pv.productID

                    GROUP BY o.orderID
                    ORDER BY o.orderID ASC
                    ";

    $result = mysqli_query($conn, $select_orders);

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <link rel="stylesheet" href="css/order.css">
    <style>
        .total-th{
            position: relative;
            left: 0px;
        }

        .status-th{
            position: relative;
            left: 0px;
        }

        .action-th{
            position: relative;
            left: 0px;
        }

        .status{
            position: relative;
            left: 0px;
        }

        .total{
            position: relative;
            left: -10px;
        }

        .order-actions{
            position: relative;
            left: -100px;
        }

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

    </style>
</head>

<body>

    <nav class="sidebar" id="sidebar">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="product.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="order.php" class="active-link"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="customer.php"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="message.php"><i class="fa-solid fa-comments"></i> Messages</a>
        <a href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
    </nav>

    <div class="top-nav">
        <button class="menu-btn" onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
       
        <div class="nav-right">
            <div class="admin-profile" id="profileWrapper"
                onclick="toggleDropdown('profileDropdown', 'profileWrapper')">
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

    <div class="main-wrapper" id="mainWrapper">

        <div class="orders-header">
            <h2>Orders</h2>
            <div class="filter-buttons"> 
                <button class="active" onclick="filterOrders('all', this)">All</button>
                <button id="pendingBtn" onclick="filterOrders('pending', this)">Pending</button> <!--updated pendingggggggggggggggggggggggggggggggggggggggggg-->
                <button onclick="filterOrders('completed', this)">Completed</button>
                <button onclick="filterOrders('cancelled', this)">Cancelled</button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Quantity</th>
                        <th class="total-th">Total</th>
                        <th class="status-th">Status</th>
                        <th class="action-th">Action</th>
                    </tr>
                </thead>
                <tbody id="orderTable">
                    <?php
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr data-status="<?php echo strtolower($row["orderStatus"]); ?>">
                        <td><?php echo "#GB-" . $row["orderID"]; ?></td>
                        <td><?php echo $row["customerName"]; ?></td>
                        <td><?php echo $row["products"]; ?></td>
                        <td><?php echo $row["color"]; ?></td>
                        <td><?php echo $row["quantity"]; ?></td>
                        <td class="total"> ₱<?php echo $row["totalAmount"]; ?></td>
                        <td><span class="status <?php echo $row["orderStatus"]; ?>"><?php echo $row["orderStatus"]; ?></span></td>
                        <td class="order-actions">

                            <a href="viewOrderPending.php?orderID=<?php echo $row['orderID']; ?>">
                                <button class="action-btn">
                                    <i class="fa-solid fa-eye"></i> View
                                </button>
                            </a>
                            
                            <button onclick="openModal(
                                '<?php echo $row['orderID']; ?>',
                                '<?php echo $row['customerName']; ?>',
                                '<?php echo $row['products']; ?>',
                                '<?php echo '₱' . $row['totalAmount']; ?>',
                                '<?php echo $row['orderStatus']; ?>',
                                '<?php echo $row['color']; ?>'
                            )" class="update-btn" <?php if($row['orderStatus'] === 'Completed' || $row['orderStatus'] === 'Cancelled') echo 'disabled'; ?>
                            ><i class="fa-solid fa-pen"></i> Update</button>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!--MODAL NG UPDATEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEE -->

    <div class="overlay" id="overlay">
        
        <div class="modal">
            <button class="mclose" onclick="closeModal()">&#10005;</button>
            <div id="prod-img-wrap"></div>
            <div class="modal-body">
                <div class="prod-name" id="productName"></div>
                <div class="order-id" id="orderNumber"></div>
                <div class="info-row"><span class="ilabel">Customer</span><span class="ival" id="customerName"></span></div>
                <div class="info-row"><span class="ilabel">Total</span><span class="ival" id="orderTotal"></span></div>
                <div class="info-row"><span class="ilabel">Status</span><span class="ival" id="orderStatus"></span></div>
                <div class="divider"></div>
                <div class="action-label">What would you like to do with this order?</div>
                <div class="action-choices">
                    <button class="choice btn-accept" onclick="handleAction('accept')">&#10003; Complete</button>
                    <button class="choice btn-decline" onclick="handleAction('decline')">&#10005; Cancel Order</button>
                </div>
            </div>
        </div>
    </div>
    <div class="toast" id="toast"></div>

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

    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
    <script src="js/order.js"></script>

    <script>
        function openModal(orderId, customer, product, total, status, productType) {
            selectedOrderId = orderId;

            document.getElementById('orderNumber').textContent = 'Order #GB-' + orderId;
            document.getElementById('productName').textContent = product;
            document.getElementById('customerName').textContent = customer;
            document.getElementById('orderTotal').textContent = total;
            document.getElementById('orderStatus').textContent = status;

            var imageWrapper = document.getElementById('prod-img-wrap');
            var imageUrl = "uploads/glambeauty.png";
            var fallbackUrl = "uploads/glambeauty.png";

            var image = document.createElement('img');
            image.className = 'product-img';
            image.src = imageUrl;
            image.alt = product;
            image.onerror = function() {
                if (fallbackUrl) {
                image.src = fallbackUrl;
                image.onerror = function() {
                    imageWrapper.innerHTML = '<div class="product-img-placeholder" style="background:#fce4ef;"><img src="" alt="No image" style="width:80px;height:80px;object-fit:contain;opacity:0.4;"/></div>';
                };
                } else {
                imageWrapper.innerHTML = '<div class="product-img-placeholder" style="background:#fce4ef;"><img src="" alt="No image" style="width:80px;height:80px;object-fit:contain;opacity:0.4;"/></div>';
                }
            };

            imageWrapper.innerHTML = '';
            imageWrapper.appendChild(image);

            document.getElementById('overlay').classList.add('open');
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