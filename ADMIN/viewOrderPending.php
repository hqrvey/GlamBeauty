<?php
    include "connect.php";

    if (!isset($_GET["orderID"])) {
        die("Order ID not found.");
    }

    $orderID = (int) $_GET["orderID"];

    $select_orders = "
        SELECT 
            o.orderID,
            o.userID,
            o.totalAmount,
            o.orderDate,
            oi.order_itemID,
            oi.quantity,
            oi.price_each,
            oi.orderStatus,
            p.productName,
            pv.color,

            COALESCE(CONCAT(a.firstName, ' ', a.lastName), go.fullName) AS customerName,
            COALESCE(c.email, go.email) AS email,
            COALESCE(a.phoneNo, go.phoneNo) AS phoneNo,

            CASE WHEN o.userID IS NULL THEN go.address ELSE ad.houseNo END AS houseNo,
            CASE WHEN o.userID IS NULL THEN '' ELSE ad.barangay END AS barangay,
            CASE WHEN o.userID IS NULL THEN '' ELSE ad.city END AS city,
            CASE WHEN o.userID IS NULL THEN '' ELSE ad.province END AS province,
            CASE WHEN o.userID IS NULL THEN '' ELSE ad.zipCode END AS zipCode,

            pay.payment_method,
            pay.payment_status,
            pay.paymentDate

        FROM orders o
        JOIN ordereditems oi ON oi.orderID = o.orderID
        JOIN productvariant pv ON pv.variantID = oi.variantID
        JOIN products p ON p.productID = pv.productID

        LEFT JOIN account a ON o.userID = a.userID
        LEFT JOIN credentials c ON c.userID = o.userID
        LEFT JOIN address ad ON ad.addressID = a.addressID
        LEFT JOIN guestorders go ON go.orderID = o.orderID
        LEFT JOIN payment pay ON pay.orderID = o.orderID

        WHERE o.orderID = $orderID
    ";

    $result = mysqli_query($conn, $select_orders);

    if (!$result || mysqli_num_rows($result) == 0) {
        die("Order not found.");
    }

    $orderInfo = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Order Details Pending</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/viewOrderInfo.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
</head>

<body>

    <nav class="sidebar" id="sidebar">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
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

            <div class="nav-icon" id="bellWrapper" onclick="toggleDropdown('bellDropdown', 'bellWrapper')">
                <i class="fa-solid fa-bell"></i>
                <span class="badge" id="bellBadge">3</span>
                <div class="dropdown" id="bellDropdown">
                    <div class="dropdown-header">Notifications
                        <button class="mark-read-btn" onclick="clearNotifs('bellBadge', 'bellDropdown', event)">Mark all
                            read</button>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-bell"></i></div>
                        <div class="notif-text">
                            <p><strong>System Alert:</strong> Your session will expire soon.</p><span>2 minutes ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-bell"></i></div>
                        <div class="notif-text">
                            <p><strong>Reminder:</strong> Team meeting at 3:00 PM today.</p><span>1 hour ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-bell"></i></div>
                        <div class="notif-text">
                            <p><strong>Update:</strong> New version available for download.</p><span>3 hours ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                </div>
            </div>

            <div class="nav-icon" id="msgWrapper" onclick="toggleDropdown('msgDropdown', 'msgWrapper')">
                <i class="fa-solid fa-envelope"></i>
                <span class="badge" id="msgBadge">5</span>
                <div class="dropdown" id="msgDropdown">
                    <div class="dropdown-header">Messages
                        <button class="mark-read-btn" onclick="clearNotifs('msgBadge', 'msgDropdown', event)">Mark all
                            read</button>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <p><strong>Alice:</strong> Can you review my PR?</p><span>5 minutes ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <p><strong>Bob:</strong> The report is ready for review.</p><span>30 minutes ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <p><strong>Carol:</strong> Let's sync up tomorrow morning.</p><span>2 hours ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <p><strong>Dave:</strong> Thanks for the help earlier!</p><span>4 hours ago</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                    <div class="notif-item">
                        <div class="notif-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                        <div class="notif-text">
                            <p><strong>Eve:</strong> Don't forget the Friday deadline.</p><span>Yesterday</span>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                </div>
            </div>

            <div class="admin-profile" id="profileWrapper" onclick="toggleDropdown('profileDropdown', 'profileWrapper')">
                <img src="" alt="Profile">
                <span>Soft Glam Admin</span>
                <div class="profile-dropdown" id="profileDropdown">
                    <a href="adminprofile.php" class="active-link"><i class="fa-solid fa-user"></i> My Profile</a>
                    <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
                    <a href="#" onclick="return false;"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-wrapper" id="mainWrapper">
        <a href="order.php" class="back">← Back to Orders</a>
        <h1>Order Details</h1>

        <div class="header-card <?php echo strtolower($orderInfo["orderStatus"]); ?>">
            <div>
                <strong>Order <?php echo "#GB-" . $orderInfo["orderID"]; ?></strong><br>
                <?php 
                    $date = new DateTime($orderInfo["orderDate"]);
                    $monthtime = $date->format("F j, Y ● g:i A");
                ?>
                <small><?php echo $monthtime; ?></small>
            </div>
            <div class="status <?php echo $orderInfo["orderStatus"]; ?>">
                <?php echo $orderInfo["orderStatus"]; ?>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <h3>Customer</h3>
                <div class="info">
                    <?php echo $orderInfo["customerName"]; ?>
                    <span><?php echo $orderInfo["email"]; ?></span>
                    <span><?php echo $orderInfo["phoneNo"]; ?></span>
                </div>
            </div>

            <div class="card">
                <h3>Shipping</h3>
                <div class="info">
                    <?php if ($orderInfo["userID"] === null) { ?>
                        <?php echo $orderInfo["houseNo"]; ?>
                    <?php } else { ?>
                        <?php echo $orderInfo["houseNo"]; ?>, <?php echo $orderInfo["barangay"]; ?>
                        <span><?php echo $orderInfo["city"]; ?>, <?php echo $orderInfo["province"]; ?></span>
                        <span>ZIP <?php echo $orderInfo["zipCode"]; ?></span>
                    <?php } ?>
                </div>
            </div>

            <div class="card">
                <h3>Payment</h3>
                <div class="info">
                    <?php echo $orderInfo["payment_method"] ?: "Unavailable"; ?>
                    <span>
                        Transaction Date: 
                        <?php echo (!empty($orderInfo["paymentDate"])) ? $orderInfo["paymentDate"] : "Unavailable"; ?>
                    </span>
                    <span>
                        Status: 
                        <?php echo !empty($orderInfo["payment_status"]) ? $orderInfo["payment_status"] : "Unavailable"; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="items">
            <h3 style="margin-bottom:15px;">Order Items</h3>
            <table>
                <tr>
                    <th>Product</th>
                    <th>Variant</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
                <?php 
                $row = $orderInfo;
                do { ?>
                <tr>
                    <td><?php echo $row["productName"]; ?></td>
                    <td><?php echo $row["color"]; ?></td>
                    <td><?php echo "₱" . number_format($row["price_each"], 2); ?></td>
                    <td><?php echo $row["quantity"]; ?></td>
                    <td><?php echo "₱" . number_format($row["quantity"] * $row["price_each"], 2); ?></td>
                </tr>
                <?php } while ($row = mysqli_fetch_assoc($result)); ?>
            </table>

            <div class="summary">
                <span class="total">Grand Total: ₱<?php echo number_format($orderInfo["totalAmount"], 2); ?></span>
            </div>
        </div>
    </div>

    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
</body>

</html>