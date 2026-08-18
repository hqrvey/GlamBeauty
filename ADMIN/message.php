<?php
include "connect.php";

$sql = "
    SELECT acc.userID, acc.firstName, acc.lastName, 
        MAX(m.date_sent) as last_time,
        SUBSTRING_INDEX(GROUP_CONCAT(m.message ORDER BY m.date_sent DESC), ',', 1) as last_message
    FROM messages m
    INNER JOIN account acc ON m.id = acc.userID
    GROUP BY acc.userID
    ORDER BY last_time DESC
    ";

    $resultUsers = mysqli_query($conn, $sql);

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Messages – Soft Glam Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <link rel="stylesheet" href="css/message.css">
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
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="product.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="customer.php"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="message.php" class="active-link"><i class="fa-solid fa-comments"></i> Messages</a>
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
        <div class="message-container">

            <div class="conv-panel">
                <div class="conv-header">
                    <h2>Messages</h2>
                </div>

                <div class="conv-list">

                    <?php while ($user = mysqli_fetch_assoc($resultUsers)) { ?>
                        <div class="conv-item" onclick="openChat(event, <?php echo $user['userID']; ?>, '<?php echo $user['firstName'].' '.$user['lastName']; ?>')">
                            <div class="conv-avatar">
                                <span class="initials"><?php echo strtoupper(substr($user['firstName'], 0, 1) . substr($user['lastName'], 0, 1)); ?></span>
                                <span class="online-dot"></span>
                            </div>
                            <div class="conv-body">
                                <div class="conv-top">
                                    <span class="conv-name"><?php echo $user['firstName'] . " " . $user['lastName']; ?></span>
                                </div>
                                <p class="conv-preview"><?php echo htmlspecialchars($user['last_message']); ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <main class="chat-window">
                <div class="chat-head">
                    <div class="conv-avatar">
                        <span class="initials">DR</span>
                        <span class="online-dot"></span>
                    </div>
                    <div class="chat-head-info">
                        <div class="chat-head-name">Denise Rain</div>
                        <div class="chat-head-sub">Online</div>
                    </div>
                    <div class="chat-head-actions">
                        <form id="viewCustomerForm" method="POST" action="viewCustomer.php">
                            <input type="hidden" name="userID" id="customerIDInput">
                            <button type="submit" class="head-action" title="Customer profile">
                                <i class="fa-solid fa-user"></i>
                            </button>
                        </form>
                    </div>
                </div>


                <div class="chat-messages" id="chatMessages">

                    <div class="bubble-wrap customer-wrap">
                        <div class="conv-avatar bubble-avatar">
                            <span class="ini"></span>
                        </div>
                        <div class="bubble-col">
                            <div class="bubble"></div>
                        </div>
                    </div>

                    <div class="bubble-wrap admin-wrap">
                        <div class="conv-avatar bubble-avatar admin-av">
                            <span class="ini"></span>
                        </div>
                        <div class="bubble-col">
                            <div class="bubble"></div>
                        </div>
                    </div>

                </div>

                <div class="quick-replies">
                    <button class="qr-chip" onclick="insertQR(this)">Thanks for reaching out!</button>
                    <button class="qr-chip" onclick="insertQR(this)">Your order has been shipped!</button>
                    <button class="qr-chip" onclick="insertQR(this)">We'll look into this right away.</button>

                </div>

                <div class="chat-footer">
                    <div class="input-row">
                        <textarea class="chat-input-field" id="msgInput" rows="1"
                            placeholder="Type your reply…"></textarea>
                        <div class="input-actions">
                            <button class="send-btn" onclick="sendMessage()" title="Send">
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                    <div class="footer-hint">Press Enter to send · Shift+Enter for new line</div>
                </div>

            </main>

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

    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
    <script src="js/message.js"></script>
    <script>
        let currentUserID = null;
        let chatInterval = null;

        function openChat(event, userID, name) {

            currentUserID = userID;

            if (chatInterval) {
                clearInterval(chatInterval);
            }

            // load immediately first
            loadChat(userID);

            // then start polling
            chatInterval = setInterval(() => {
                if (currentUserID) {
                    loadChat(currentUserID);
                }
            }, 2000); // 2 seconds (safe)

            // update header
            document.querySelector(".chat-head-name").innerText = name;

            document.getElementById("customerIDInput").value = userID;

            const initials = name.split(" ").map(n => n[0]).join("").toUpperCase();
            document.querySelector(".chat-head .initials").innerText = initials;

            document.querySelectorAll(".conv-item").forEach(el => el.classList.remove("active"));
            event.currentTarget.classList.add("active");
        }

        function loadChat(userID) {
            fetch("chat.php?userID=" + userID)
                .then(res => res.text())
                .then(data => {
                    const chatBox = document.getElementById("chatMessages");
                    const isAtBottom = chatBox.scrollTop + chatBox.clientHeight >= chatBox.scrollHeight - 50;

                    chatBox.innerHTML = data;

                    // auto scroll only if user was already at bottom
                    if (isAtBottom) {
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                });
        }

        function sendMessage() {
            const msgInput = document.getElementById("msgInput");
            const message = msgInput.value.trim();

            if (!message || !currentUserID) return;

            fetch("sendAdminMessage.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "userID=" + currentUserID + "&message=" + encodeURIComponent(message)
            })
            .then(res => res.text())
            .then(data => {
                if (data === "success") {
                    msgInput.value = "";
                    loadChat(currentUserID); // refresh chat
                } else {
                    console.log("Failed to send message");
                }
            });
        }

        setInterval(() => {
            if (currentUserID) {
                loadChat(currentUserID);
            }
        }, 2000);

        window.onload = function() {
            const firstChat = document.querySelector(".conv-item");
            if (firstChat) firstChat.click();
        };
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