<?php
    include "connect.php";

    $sql = "SELECT * FROM adminprofile";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/notifs.css">
    <link rel="stylesheet" href="css/adminprofile.css">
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

            <div class="admin-profile" id="profileWrapper"
                onclick="toggleDropdown('profileDropdown', 'profileWrapper')">
                <img src="<?php echo $row["photo"]; ?>" alt="Profile">
                <span> <?php echo $row["firstName"] . " " . $row["lastName"]; ?></span>
                <div class="profile-dropdown" id="profileDropdown">
                    <a href="adminprofile.php" class="active-link"><i class="fa-solid fa-user"></i> My Profile</a>
                    <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
                    <a href="#" onclick="return false;"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-wrapper" id="mainWrapper">
        <div class="profile-wrap">

            <div class="page-title">
                <h1><i class="fa-solid fa-user"></i> My Profile</h1>
                <p>Manage your admin account information</p>
            </div>

            <div class="profile-card avatar-card">
                <div class="avatar-circle" id="avatarCircle">
                    <?php
                        $photo = !empty($row["photo"]) ? $row["photo"] : "default.png";
                    ?>
                    <img src="<?php echo htmlspecialchars($photo); ?>" alt="Profile">
                </div>
                <div class="avatar-details">
                    <div class="avatar-name"><?php echo $row["firstName"] . " " . $row["lastName"]; ?></div>
                </div>
                <label class="btn-outline" for="avatarInput">
                    <i class="fa-solid fa-camera"></i> Change Photo
                </label>
                <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none"
                    onchange="previewAvatar(event)">
            </div>

            <div class="profile-grid">

                <div class="profile-card">
                    <div class="form-section-title"><i class="fa-solid fa-user"></i> Personal Information</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>First Name</label>
                            <input id="firstName" type="text" value="<?php echo $row["firstName"]; ?>">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input id="lastName" type="text" value="<?php echo $row["lastName"]; ?>">
                        </div>
                        <div class="form-group full">
                            <label>Email Address</label>
                            <input id="email" type="email" value="<?php echo $row["email"]; ?>">
                        </div>
                        <div class="form-group full">
                            <label>Phone Number</label>
                            <input id="phoneNo" type="tel" value="<?php echo $row["phoneNo"]; ?>">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn-primary" onclick="saveProfile(this)">Save Changes</button>
                    </div>
                </div>

                <div class="profile-card">
                    <div class="form-section-title"><i class="fa-solid fa-shield-halved"></i> Admin Account</div>
                    <div class="form-grid">
                        <div class="form-group full">
                            <label>Username</label>
                            <input type="text" id="username" value="<?php echo $row["username"]; ?>">
                        </div>
                        <div class="form-group full">
                            <label>Role</label>
                            <input type="text" value="Super Administrator" disabled>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn-primary" onclick="saveProfile(this)">Update Account</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
    <script src="js/adminprofile.js"></script>

</body>

</html>