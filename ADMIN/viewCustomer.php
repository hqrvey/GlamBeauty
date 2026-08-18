<?php
    include "connect.php";

    $userID = $_POST["userID"];

    //select lang natin yung customer info
    $select_customers = "SELECT CONCAT(acc.firstName, ' ', acc.lastName) AS customerName,
                            c.email, acc.phoneNo, oi.quantity,
                            CONCAT(ad.houseNo, ' ', ad.barangay) AS streetBrgy,
                            ad.city, ad.province, ad.zipCode
                        FROM account acc
                        LEFT JOIN credentials c ON c.userID = acc.userID
                        LEFT JOIN orders o ON o.userID = acc.userID
                        LEFT JOIN ordereditems oi ON oi.orderID = o.orderID
                        LEFT JOIN address ad ON ad.addressID = acc.addressID
                        WHERE acc.userID = $userID;
                        ";

    $result = mysqli_query($conn, $select_customers);

    //select naman yung summary ng kaniyang spending
    $select_customer_summary = "SELECT SUM(o.totalAmount) AS total_spent,
                                    SUM(order_items.total_quantity) AS total_orders,
                                    MAX(o.orderDate) AS recent_order
                                FROM orders o
                                LEFT JOIN (
                                    SELECT orderID, SUM(quantity) AS total_quantity
                                    FROM ordereditems
                                    GROUP BY orderID
                                ) order_items ON order_items.orderID = o.orderID
                                WHERE o.userID = $userID;
                                ";
    $res_summary = mysqli_query($conn, $select_customer_summary);

    //history ng kaniyang pagiging gastador
    $select_order_history = "SELECT o.orderID, p.productName, pv.color, oi.quantity, oi.price_each,  
                                oi.orderStatus, o.orderDate
                            FROM orders o  
                            JOIN ordereditems oi ON oi.orderID = o.orderID  
                            JOIN productvariant pv ON pv.variantID = oi.variantID  
                            JOIN products p ON p.productID = pv.productID  
                            WHERE o.userID = $userID  
                            ORDER BY o.orderDate DESC;
                            ";
    $order_history = mysqli_query($conn, $select_order_history);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Customer Details</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="css/viewCustomer.css">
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
                        <p><strong>System Alert:</strong> Your session will expire soon.</p><span>2 minutes
                            ago</span>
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
        <?php
            $row = mysqli_fetch_assoc($result);
        ?>
        <div class="container">
            <div class="profile-card">
                <div class="profile-img">D</div>

                <div class="profile-info">
                    <h2><?php echo $row["customerName"]; ?></h2>
                    <p><?php echo $row["email"]; ?></p>
                    <p><?php echo $row["phoneNo"]; ?></p>
                    <span class="status active">Active Customer</span> 
                </div>
            </div>

            <div class="section-box">
                <h3>Address Information</h3>

                <div class="info-grid">
                    <div class="info-item">
                        <strong>Street/Barangay:</strong><br>
                        <?php echo $row["streetBrgy"]; ?>
                    </div>

                    <div class="info-item">
                        <strong>City:</strong><br>
                        <?php echo $row["city"]; ?>
                    </div>

                    <div class="info-item">
                        <strong>Province:</strong><br>
                        <?php echo $row["province"]; ?>
                    </div>

                    <div class="info-item">
                        <strong>ZIP Code:</strong><br>
                        <?php echo $row["zipCode"]; ?>
                    </div>
                </div>
            </div>

            <div class="section-box">
                <h3>Customer Summary</h3>
            <?php
                $summary = mysqli_fetch_assoc($res_summary);
            ?>
                <div class="stats">
                    <div class="stat-box">
                        <h4>Total Orders</h4>
                        <p><?php 
                                if(!empty($summary["total_orders"])){
                                    echo $summary["total_orders"]; 
                                }
                                else {
                                    echo "-";
                                }
                            ?></p>
                    </div>

                    <div class="stat-box">
                        <h4>Total Spent</h4>
                        <p><?php 
                                if(!empty($summary["total_spent"])){
                                    echo "₱" . $summary["total_spent"];
                                }
                                else{
                                    echo "-";
                                }
                                
                            ?></p>
                    </div>

                    <div class="stat-box">
                        <h4>Recent Order</h4>
                        <?php
                            $datetime = new DateTime($summary["recent_order"]);
                            $recent_order = $datetime->format("F j, Y ● g:i A");
                        ?>
                        <p><?php 
                                if(!empty($summary["recent_order"])){
                                    echo $recent_order; 
                                }
                                else{
                                    echo "-";
                                }
                            ?></p>
                    </div>
                </div>
            </div>

            <div class="section-box">
                <h3>Order History</h3>

                <table>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Order Date</th>
                    </tr>

                    <?php
                        while($orhis = mysqli_fetch_assoc($order_history)){
                    ?>
                    <tr>
                        <td><?php echo $orhis["orderID"] ?></td>
                        <td><?php echo $orhis["productName"] ?></td>
                        <td><?php echo $orhis["color"] ?></td>
                        <td>₱<?php echo $orhis["quantity"] * $orhis["price_each"] ?></td>
                        <td><?php echo $orhis["orderStatus"] ?></td>

                        <?php
                            $orderDateTime = new DateTime($orhis["orderDate"]);
                            $orderDateTime = $orderDateTime->format("F j, Y ● g:i A");
                        ?>
                        <td><?php echo $orderDateTime; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
        <script src="js/sidebar.js"></script>
        <script src="js/notifs.js"></script>
    </body>

</html>