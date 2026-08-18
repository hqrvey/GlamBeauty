<?php
    include "connect.php";

    $select_customers = "SELECT CONCAT(acc.firstName, ' ', acc.lastName) AS customerName,
                        c.email, acc.phoneNo, acc.userID, acc.addressID, acc.isBlocked
                        FROM account acc
                        JOIN credentials c ON c.userID = acc.userID";

    $result = mysqli_query($conn, $select_customers);

    $sql = "SELECT * FROM adminprofile";
    $resadmin = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($resadmin);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Customer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/customer.css">
    <link rel="stylesheet" href="css/notifs.css">

    <style>
        .actions-th{
            position: relative;
            left: 0px;
        }

        .actions{
            position: relative;
            left: -110px;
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
        

        .block-btn{
            padding: 5px 11px;
            border: none;
            background: #ffe6ef;
            color: #e75454;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .block-btn:hover {
            background: #e75454;
            color: white;
        }

        .blockBtn{
            padding: 5px 11px;
            border: none;
            background: #ffe6ef;
            color: #e75480;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .blockBtn:hover{
            background: #e75480;
            color: white;
        }

        .cancelBtn{
            padding: 5px 11px;
            border: none;
            background: #f8ecf0;
            color: #534449;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }
        .cancelBtn:hover{
            background: #383232;
            color: white;
        }
    </style>
</head>

<body>

    <nav class="sidebar" id="sidebar">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="product.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="customer.php" class="active-link"><i class="fa-solid fa-users"></i> Customers</a>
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

        <div class="top-bar">
            <h2>Customers</h2>
        </div>

        <div class="table-container">
            <table id="customerTable">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="actions-th">Actions</th>
                </tr>
                <?php
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?php echo $row["customerName"] ?></td>
                    <td><?php echo $row["email"] ?></td>
                    <td><?php echo $row["phoneNo"] ?></td>
                    <td><span class="status status-active">Active</span></td>
                    <td class="actions">
                        <form action="viewCustomer.php" method="POST">
                            <input type="hidden" name="userID" value="<?php echo $row["userID"]; ?>">
                            <button type="submit" class="view-btn"><i class="fa-solid fa-eye"></i> View</button>
                        </form>
                        <button class="block-btn" 
                            onclick="toggleBlock(this, <?php echo $row['userID']; ?>, '<?php echo $row['isBlocked']; ?>')">
                            <i class="fa-solid <?php echo $row['isBlocked'] === 'blocked' ? 'fa-unlock' : 'fa-ban'; ?>"></i>
                            <?php echo $row['isBlocked'] === 'blocked' ? 'Unblock' : 'Block'; ?>
                        </button>
                    </td>
                </tr>
                <?php

                    }
                ?>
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

    <div class="modal-overlay" id="blockModal" style="display:none;">
        <div class="modal-box">
            <h3 id="modalText"></h3>
            <button class="blockBtn" id="confirmBlock"></button>
            <button class="cancelBtn" onclick="closeModal()">Cancel</button>
        </div>
    </div>

    <script src="js/sidebar.js"></script>
    <script src="js/notifs.js"></script>
    <script>
        let selectedUserID = null;
        let selectedAction = null;

        function toggleBlock(btn, userID, currentStatus) {
            const blockModal = document.getElementById("blockModal");
            const modalText = document.getElementById("modalText");

            // determine action
            selectedAction = currentStatus === "blocked" ? "unblock" : "block";
            selectedUserID = userID;

            // update modal text
            modalText.textContent = `Are you sure you want to ${selectedAction} this customer?`;

            document.getElementById("confirmBlock").textContent = selectedAction.charAt(0).toUpperCase() + selectedAction.slice(1);;
            
            // show modal
            blockModal.style.display = "flex";
        }

        // confirm button (ONLY defined once)
        document.getElementById("confirmBlock").addEventListener("click", function () {
            fetch("toggleBlock.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ userID: selectedUserID, action: selectedAction })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert("Failed: " + data.message);
                }
            })
            .catch(err => console.error("Error:", err));
        });

        function closeModal() {
            document.getElementById("blockModal").style.display = "none";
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