<?php
    include "connect.php";

    $sql = mysqli_query($conn, "SELECT storeName, description, email, phoneNo, address FROM storeinfo");
    $row = mysqli_fetch_assoc($sql);

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <link rel="stylesheet" href="css/settings.css">

    <style>
        .btn-update{
            padding: 10px 28px;
            background: #e75480;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.15s, transform 0.1s;
            margin: 0px 5px;
        }

        .btn-update:hover {
            opacity: 0.9;
        }

        .btn-update:active {
            transform: scale(0.98);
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
        <a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="customer.php"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="message.php"><i class="fa-solid fa-comments"></i> Messages</a>
        <a href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="settings.php" class="active-link"><i class="fa-solid fa-gear"></i> Settings</a>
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
        <div class="settings-wrap">

            <div class="settings-nav">
                <h3 class="settings-nav-title">Settings</h3>
                <a href="#store" class="settings-nav-link active"><i class="fa-solid fa-store"></i> Store Info</a>
                <a href="#security" class="settings-nav-link"><i class="fa-solid fa-shield-halved"></i> Security</a>
            </div>

            <div class="settings-content">

                <section class="settings-section" id="store">
                    <div class="section-header">
                        <h2><i class="fa-solid fa-store"></i> Store Info</h2>
                        <p id="pubdets">Update your store's public details</p>
                    </div>
                    <div class="settings-card">
                        <div class="form-grid">
                            <form action="editStoreInfo.php" method="POST">
                                <div class="form-group full">
                                    <label>Store Name</label>
                                    <input name="storeName" type="text" value="<?php echo $row["storeName"]; ?>">
                                </div>
                                <div class="form-group full">
                                    <label>Store Description</label>
                                    <textarea name="storeDesc" rows="3"><?php echo $row["description"]; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Store Email</label>
                                    <input name="storeEmail" type="email" value="<?php echo $row["email"]; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Store Phone</label>
                                    <input name="storePhone" type="tel" value="<?php echo $row["phoneNo"]; ?>" readonly>
                                </div>
                                <div class="form-group full">
                                    <label>Store Address</label>
                                    <input name="storeAddress" type="text" value="<?php echo $row["address"] ?>">
                                </div>
                            </div>
                            <div class="card-footer">
                                <input type="submit" name="saveStoreInfoBtn" class="btn-primary" value="Save Changes">
                            </div>
                        </form>
                        
                        
                    </div>
                </section>

                <section class="settings-section" id="security">
                    <div class="section-header">
                        <h2><i class="fa-solid fa-shield-halved"></i> Security</h2>
                        <p>Keep your admin account safe</p>
                    </div>
                    <div class="settings-card">
                        <div class="form-grid">
                            <div class="form-group full">
                                <label>Current Password</label>
                                <div class="input-eye">
                                    <input type="password" id="currPass" placeholder="Enter current password">
                                    <i class="fa-regular fa-eye" onclick="togglePass('currPass', this)"></i>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <div class="input-eye">
                                    <input type="password" id="newPass" placeholder="Enter new password">
                                    <i class="fa-regular fa-eye" onclick="togglePass('newPass', this)"></i>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <div class="input-eye">
                                    <input type="password" id="confPass" placeholder="Confirm new password">
                                    <i class="fa-regular fa-eye" onclick="togglePass('confPass', this)"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button class="btn-update" onclick="updatePassword()">Update Password</button>
                            
                        </div>
                    </div>
                </section>

            </div>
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
    <script src="js/settings.js"></script>
    <script>
        function updatePassword() {

            console.log("FUNCTION RUNNING");

            const data = new FormData();
            data.append("currentPassword", document.getElementById("currPass").value);
            data.append("newPassword", document.getElementById("newPass").value);
            data.append("confPassword", document.getElementById("confPass").value);

            fetch("updatePassword.php", {
                method: "POST",
                body: data
            })
            .then(res => res.text())
            .then(response => {
                alert(response);
                location.reload();
            }).catch(err => console.error(err));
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