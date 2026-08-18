reports.php
<?php
    include "connect.php";

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);
?>


<!DOCTYPE html>
<html>

<head>
    <title>Reports</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <link rel="stylesheet" href="css/reports.css">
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

        .btn-export {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            background: #920808;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 10px rgba(43, 87, 154, 0.2);
        }

        .btn-export:hover {
            background: #b92626;
            transform: translateY(-2px);
        }

    </style>
</head>

<body>

    <nav class="sidebar" id="sidebar">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="product.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="customer.php"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="message.php"><i class="fa-solid fa-comments"></i> Messages</a>
        <a href="reports.php" class="active-link"><i class="fa-solid fa-chart-line"></i> Reports</a>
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

        <div class="reports-topbar">
            <div>
                <h2 class="dashboard-title">Reports Overview</h2>
                <p class="reports-sub">Glam Beauty &nbsp;·&nbsp; <span id="monthLabel"></span></p>
            </div>
            <div class="reports-actions">
                <button class="btn-export" onclick="exportWord()">
                    <i class="fa-solid fa-file-pdf"></i> Export to PDF
                </button>
            </div>
        </div>

        <?php
            $select_revenue = mysqli_query($conn, "SELECT current_month, previous_month, 
                CONCAT(ROUND(((current_month - previous_month) / NULLIF(previous_month, 0)) * 100, 2),'%'
                                                    ) AS percent_change
                                                    FROM (
                                                        SELECT
                                                            (SELECT SUM(o.totalAmount)
                                                            FROM orders o
                                                            LEFT JOIN ordereditems oi ON orderStatus = 'Completed'
                                                            AND MONTH(orderDate) = MONTH(CURDATE())
                                                            AND YEAR(orderDate) = YEAR(CURDATE())
                                                            ) AS current_month,

                                                            (SELECT SUM(totalAmount)
                                                            FROM orders o
                                                            LEFT JOIN ordereditems oi ON orderStatus = 'Completed'
                                                            AND MONTH(orderDate) = MONTH(CURDATE() - INTERVAL 1 MONTH)
                                                            AND YEAR(orderDate) = YEAR(CURDATE() - INTERVAL 1 MONTH)
                                                            ) AS previous_month
                                                    ) AS revenue" );
        ?>

        <div class="card-container">
            <?php
                while($rev = mysqli_fetch_assoc($select_revenue)){
            ?>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-peso-sign"></i></div>
                <h3>Total Revenue</h3>
                <div class="card-number">₱<?php echo $rev["current_month"]; ?></div>
                <div class="card-trend up"><i class="fa-solid fa-arrow-trend-up"></i><?php echo $rev["percent_change"]; ?> vs. last month</div>
            </div>

            <?php
                } 

                $total_orders = mysqli_query($conn, "SELECT
                                                current_month,
                                                previous_month,
                                                CONCAT(
                                                    ROUND(
                                                        ((current_month - previous_month) / NULLIF(previous_month, 0)) * 100,
                                                        2
                                                    ),
                                                    '%'
                                                ) AS percent_change
                                            FROM (
                                                SELECT
                                                    -- Current Month Orders
                                                    COALESCE(SUM(CASE 
                                                        WHEN MONTH(o.orderDate) = MONTH(CURDATE())
                                                        AND YEAR(o.orderDate) = YEAR(CURDATE())
                                                        AND oi.orderStatus = 'Completed'
                                                        THEN oi.quantity
                                                    END), 0) AS current_month,

                                                    -- Previous Month Orders
                                                    COALESCE(SUM(CASE 
                                                        WHEN MONTH(o.orderDate) = MONTH(CURDATE() - INTERVAL 1 MONTH)
                                                        AND YEAR(o.orderDate) = YEAR(CURDATE() - INTERVAL 1 MONTH)
                                                        AND oi.orderStatus = 'Completed'
                                                        THEN oi.quantity
                                                    END), 0) AS previous_month

                                                FROM orderedItems oi
                                                JOIN orders o ON oi.orderID = o.orderID
                                            ) AS data;");
                while($res = mysqli_fetch_assoc($total_orders)){
            ?>
            <a href="order.php">
                <div class="card">
                    <div class="card-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <h3>Total Orders</h3>
                    <div class="card-number"><?php echo $res["current_month"]; ?></div>
                    <div class="card-trend up"><i class="fa-solid fa-arrow-trend-up"></i> <?php echo $res["percent_change"]; ?> vs last month</div>
                </div>
            </a>
            <?php
                }

                $select_newcustomers = mysqli_query($conn, "SELECT
                        current_month,
                        previous_month,
                        CONCAT(ROUND(
                            ((current_month - previous_month) / NULLIF(previous_month, 0)) * 100,
                            2
                        ),'%') AS percent_change
                    FROM (
                        SELECT
                            -- New customers THIS month
                            SUM(CASE 
                                WHEN MONTH(first_order_date) = MONTH(CURDATE())
                                AND YEAR(first_order_date) = YEAR(CURDATE())
                                THEN 1 ELSE 0
                            END) AS current_month,

                            -- New customers LAST month
                            SUM(CASE 
                                WHEN MONTH(first_order_date) = MONTH(CURDATE() - INTERVAL 1 MONTH)
                                AND YEAR(first_order_date) = YEAR(CURDATE() - INTERVAL 1 MONTH)
                                THEN 1 ELSE 0
                            END) AS previous_month

                        FROM (
                            -- Get first order per user
                            SELECT 
                                o.userID,
                                MIN(o.orderDate) AS first_order_date
                            FROM orders o
                            LEFT JOIN ordereditems oi ON oi.orderStatus = 'Completed'
                            GROUP BY userID
                        ) AS first_orders
                    ) AS data");

                    while($res_newcust = mysqli_fetch_assoc($select_newcustomers)){
            ?>
            <a href="customer.php">
                <div class="card">
                    <div class="card-icon"><i class="fa-solid fa-user-group"></i></div>
                    <h3>New Customers</h3>
                    <div class="card-number"> <?php echo $res_newcust["current_month"]; ?></div>
                    <div class="card-trend up"><i class="fa-solid fa-arrow-trend-up"></i> <?php echo $res_newcust["percent_change"]; ?></div>
                </div>
            </a>

            <?php
                }

                $avg_order = mysqli_query($conn, "SELECT
                            current_month,
                            previous_month,
                            CONCAT(ROUND(
                                ((current_month - previous_month) / NULLIF(previous_month, 0)) * 100,
                                2
                            ), '%') AS percent_change
                        FROM (
                            SELECT
                                -- Current Month AOV
                                ROUND(
                                    SUM(CASE 
                                        WHEN MONTH(o.orderDate) = MONTH(CURDATE())
                                        AND YEAR(o.orderDate) = YEAR(CURDATE())
                                        AND EXISTS (
                                            SELECT 1 
                                            FROM ordereditems oi 
                                            WHERE oi.orderID = o.orderID 
                                            AND oi.orderStatus = 'Completed'
                                        )
                                        THEN o.totalAmount 
                                    END)
                                    /
                                    NULLIF(COUNT(CASE 
                                        WHEN MONTH(o.orderDate) = MONTH(CURDATE())
                                        AND YEAR(o.orderDate) = YEAR(CURDATE())
                                        AND EXISTS (
                                            SELECT 1 
                                            FROM ordereditems oi 
                                            WHERE oi.orderID = o.orderID 
                                            AND oi.orderStatus = 'Completed'
                                        )
                                        THEN o.orderID 
                                    END), 0),
                                2) AS current_month,

                                -- Previous Month AOV
                                ROUND(
                                    SUM(CASE 
                                        WHEN MONTH(o.orderDate) = MONTH(CURDATE() - INTERVAL 1 MONTH)
                                        AND YEAR(o.orderDate) = YEAR(CURDATE() - INTERVAL 1 MONTH)
                                        AND EXISTS (
                                            SELECT 1 
                                            FROM ordereditems oi 
                                            WHERE oi.orderID = o.orderID 
                                            AND oi.orderStatus = 'Completed'
                                        )
                                        THEN o.totalAmount 
                                    END)
                                    /
                                    NULLIF(COUNT(CASE 
                                        WHEN MONTH(o.orderDate) = MONTH(CURDATE() - INTERVAL 1 MONTH)
                                        AND YEAR(o.orderDate) = YEAR(CURDATE() - INTERVAL 1 MONTH)
                                        AND EXISTS (
                                            SELECT 1 
                                            FROM ordereditems oi 
                                            WHERE oi.orderID = o.orderID 
                                            AND oi.orderStatus = 'Completed'
                                        )
                                        THEN o.orderID 
                                    END), 0),
                                2) AS previous_month

                            FROM orders o
                        ) AS data");

                while($avg = mysqli_fetch_assoc($avg_order)){
            ?>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-receipt"></i></div>
                <h3>Avg. Order Value</h3>
                <div class="card-number"><?php echo $avg["current_month"]; ?></div>
                <div class="card-trend up"><i class="fa-solid fa-arrow-trend-up"></i> <?php echo $avg["percent_change"]; ?> vs last month</div>
            </div>
            <?php
                }
            ?>
        </div>

        <div class="charts single">
            <div class="chart-box">
                <div class="chart-box-header">
                    <h3>Sales Overview</h3>
                </div>
                <div class="sales-graph">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="charts">
            <div class="chart-box">
                <h3>Best Selling Products</h3>
                <div class="bar-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
            <div class="chart-box">
                <h3>Order Summary</h3>
                <div class="pie">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>
        </div>
        <div class="table-section">
            <div class="table-header">
                <h3>Recent Orders</h3>
            </div>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                </tr>

                <?php
                    $select_recent_orders = "SELECT 
                        o.orderID,
                        COALESCE(CONCAT(a.firstName, ' ', a.lastName), go.fullName) AS customer_name,
                        GROUP_CONCAT(CONCAT(prod.productName, ' x', oi.quantity) SEPARATOR '<br>') AS products, 
                        GROUP_CONCAT(pv.color SEPARATOR '<br>') AS color,
                        SUM(oi.quantity) AS quantity,
                        o.totalAmount,
                        oi.orderStatus,
                        o.userID,
                        o.orderDate,
                        pay.payment_method
                    FROM orders o
                    LEFT JOIN account a ON o.userID = a.userID
                    LEFT JOIN guestorders go ON o.orderID = go.orderID
                    JOIN payment pay ON o.orderID = pay.orderID
                    JOIN ordereditems oi ON oi.orderID = o.orderID
                    JOIN productvariant pv ON pv.variantID = oi.variantID
                    JOIN products prod ON prod.productID = pv.productID
                    GROUP BY o.orderID
                    ORDER BY o.orderID DESC";

                    $result = mysqli_query($conn, $select_recent_orders) or die(mysqli_error($conn));

                    while($row = mysqli_fetch_assoc($result)){
                ?>
                
                <tr>
                    <td><a href="viewOrderDelivered.php"><?php echo "#GB-" . $row["orderID"]; ?></a></td>
                    <td><a href="viewCustomer.php"><?php echo $row["customer_name"]; ?></a></td>
                    <td><?php echo $row["products"]; ?></td>
                    <?php
                        $orderDate = new DateTime($row["orderDate"]);
                        $orderDate = $orderDate->format("F j, Y");
                    ?>

                    <td><?php echo $orderDate; ?></td>
                    <td><?php echo $row["totalAmount"]; ?></td>
                    <td><?php echo $row["payment_method"]; ?></td>
                    <td><span class="status <?php echo strtolower($row["orderStatus"]); ?>"><?php echo $row["orderStatus"]; ?></span></td>
                </tr>

                <?php } ?>
            </table>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
    <!-- <script src="js/reports_charts.js"></script> -->
    <script src="js/reports.js"></script>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</body>

</html>