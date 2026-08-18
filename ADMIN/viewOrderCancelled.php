<!DOCTYPE html>
<html>
    <head>
        <title>Order Details Cancelled</title>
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


        <div class="main-wrapper" id="mainWrapper">
            <a href="order.php" class="back">← Back to Orders</a>
            <h1>Order Details</h1>

            <div class="header-card cancelled-header">
                <div>
                    <strong>Order #2633</strong><br>
                    <small>Feb 15, 2026 • 08:37 PM</small>
                </div>
                <div class="status cancelled">Cancelled</div>
            </div>

            <div class="card cancelled-box">
                <h3>Cancellation Details</h3>
                <div class="info"><strong>Reason:</strong> Customer requested cancellation.</div>
                <div class="info"><strong>Cancelled On:</strong> Feb 15, 2026 • 09:10 PM</div>
                <div class="info"><strong>Refund Status:</strong> Refund Processing</div>
            </div>
        </div>
        <script src="js/sidebar.js"></script>
        <script src="js/notifs.js"></script>
    </body>
</html>