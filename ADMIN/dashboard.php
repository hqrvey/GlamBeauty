<?php
    include "connect.php";

    $select_total_sales = "SELECT SUM(quantity * price_each) AS total_sales FROM ordereditems";
    $result1 = mysqli_query($conn, $select_total_sales);

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <link rel="stylesheet" href="css/dashboard.css">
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

    </style>
</head>

<body>

    <nav class="sidebar" id="sidebar">
        <a href="dashboard.php" class="active-link"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="product.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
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

        <h2 class="dashboard-title">Dashboard Overview</h2>

        <div class="charts">
            <div class="chart-box">
                <h3>Sales Overview</h3>
                <div class="sales-graph">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
            <div class="chart-box">
                <h3>Best Selling Products</h3>
                <div class="bar-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
            <div class="chart-box">
                <h3>Order Status</h3>
                <div class="pie">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card-container">
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-peso-sign"></i></div>
                <h3>Total Sales</h3>
                
                <?php while($row = mysqli_fetch_assoc($result1)){?>
                <div class="card-number">₱ <?php echo $row["total_sales"]; ?></div>
                <?php } ?>
            </div>
            <a href="order.php">
                <div class="card">
                    <div class="card-icon"><i class="fa-solid fa-box-open"></i></div>
                    <h3>Total Orders</h3>

                    <?php 
                        $select_total_orders = "SELECT SUM(quantity) AS total_orders FROM ordereditems";
                        $result2 = mysqli_query($conn, $select_total_orders);

                        while($row = mysqli_fetch_assoc($result2)){
                    ?>

                    <div class="card-number"> <?php echo $row["total_orders"]; ?></div>

                    <?php
                        }
                    ?>
                </div>
            </a>
            <a href="customer.php">
                <div class="card">
                    <div class="card-icon"><i class="fa-solid fa-user-group"></i></div>
                    <h3>Total Customers</h3>

                    <?php
                        $select_total_customers = "SELECT COUNT(*) AS total_customers FROM account";
                        $result3 = mysqli_query($conn, $select_total_customers);

                        while($row3 = mysqli_fetch_assoc($result3)){
                    ?>
                    <div class="card-number"> <?php echo $row3["total_customers"]; ?> </div>

                    <?php } ?>
                </div>
            </a>

             
            <a href="order.php?status=pending">
                <div class="card">
                    <div class="card-icon"><i class="fa-solid fa-truck"></i></div>
                    <h3>Pending Orders</h3>

                    <?php 
                        $select_pending_orders = "SELECT COUNT(orderStatus) AS pending_orders FROM ordereditems 
                                                    WHERE orderStatus = 'Pending'";
                        $result4 = mysqli_query($conn, $select_pending_orders);
                        while($row = mysqli_fetch_assoc($result4)){
                    ?>

                    <div class="card-number"> <?php echo $row["pending_orders"]; ?> </div>

                    <?php } ?>
                </div>
            </a>
        </div>

        <div class="table-section">
            <h3>Recent Orders</h3>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>

                <?php
                    $select_recent_orders = "SELECT 
                        o.orderID,
                        COALESCE(
                            CONCAT(a.firstName, ' ', a.lastName),
                            go.fullName
                        ) AS customer_name,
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
                    ORDER BY o.orderID DESC";

                    $result = mysqli_query($conn, $select_recent_orders) or die(mysqli_error($conn));

                    while($row = mysqli_fetch_assoc($result)){
                ?>

                <tr>
                    <td><a href="viewOrderDelivered.php"> <?php echo "#GB-" . $row["orderID"]; ?> </a></td>
                    <td><a href="viewCustomer.php"> <?php echo $row["customer_name"]; ?> </a></td>
                    <td> <?php echo $row["products"]; ?> </td>
                    <td> <?php echo $row["totalAmount"]; ?> </td>
                    <td><span class="status <?php echo strtolower($row["orderStatus"]) ?>"> <?php echo $row["orderStatus"]; ?> </span></td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>

    <!-- LOGOUT MODAL -->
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
    <script src="js/bestsellingproducts_bar.js"></script>
    <script src="js/salesoverview_chart.js"></script>
    <script src="js/orderstatus_doughnut.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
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