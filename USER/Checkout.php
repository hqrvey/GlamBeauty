<?php
session_start();
require_once "includes/connection.php";
require_once "includes/navbarFunctions.php";

$isLoggedIn = isset($_SESSION['userID']);

$_SESSION['redirectURL'] = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);

if (!isset($_SESSION['userID'])) {
    die("Please log in first.");
}

$toastMessage = $_SESSION['toast_message'] ?? '';
unset($_SESSION['toast_message']);

$userID = (int) $_SESSION['userID'];

if (isset($_POST['selectedItems']) && is_array($_POST['selectedItems']) && !empty($_POST['selectedItems'])) {
    $_SESSION['checkout_selected_items'] = array_map('intval', $_POST['selectedItems']);
}

$isBuyNow = !empty($_SESSION['isBuyNow']);
$buyNowItem = $_SESSION['buy_now_item'] ?? null;

$selectedItems = $_SESSION['checkout_selected_items'] ?? [];

$items = [];
$subtotal = 0;
$total = 0;

$userSql = "SELECT
                a.firstName,
                a.lastName,
                a.phoneNo AS accountPhoneNo,
                a.gcash_no,
                a.gcash_name,
                a.subscribed,
                ad.phoneNum,
                ad.receiverName,
                ad.addressID,
                ad.houseNo,
                ad.barangay,
                ad.city,
                ad.province,
                ad.zipCode
            FROM account a
            LEFT JOIN address ad ON a.addressID = ad.addressID
            WHERE a.userID = $userID
            LIMIT 1";
$userResult = mysqli_query($conn, $userSql);
$user = mysqli_fetch_assoc($userResult);


$ewan = "";
if ($isBuyNow && !empty($buyNowItem)) {
    $variantID = (int) $buyNowItem['variantID'];
    $quantity = (int) $buyNowItem['quantity'];

    $sql = "SELECT
                pv.variantID,
                p.productName,
                p.productDesc,
                p.price,
                pv.color,
                MIN(pi.path) AS path
            FROM productvariant pv
            INNER JOIN products p ON pv.productID = p.productID
            LEFT JOIN productimg pi ON pv.variantID = pi.variantID
            WHERE pv.variantID = $variantID
            GROUP BY pv.variantID";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $displayPrice = (float) $row['price'];

        if ($user["subscribed"] == 1) {
            $displayPrice *= 0.90;
            $ewan = "-10%";
        }

        $row['quantity'] = $quantity;
        $row['subtotal'] = $displayPrice * $quantity;

        $items[] = $row;
        $subtotal = $row['subtotal'];
        $total = $subtotal;
    }
} 
else if (!empty($selectedItems) && empty($_SESSION['isBuyNow'])) {
    $selectedIDs = implode(",", array_map('intval', $selectedItems));

    $sql = "SELECT 
                c.cart_itemID,
                c.variantID,
                c.quantity,
                p.productName,
                p.productDesc,
                p.price,
                pv.color,
                MIN(pi.path) AS path,
                (c.quantity * p.price) AS subtotal
            FROM cart c
            INNER JOIN productvariant pv ON c.variantID = pv.variantID
            INNER JOIN products p ON pv.productID = p.productID
            LEFT JOIN productimg pi ON pv.variantID = pi.variantID
            WHERE c.userID = $userID
            AND c.cart_itemID IN ($selectedIDs)
            GROUP BY c.cart_itemID";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if ($user["subscribed"] == 1) {
                $row['subtotal'] *= 0.90;
                $ewan = "-10%";
            }

            $items[] = $row;
            $subtotal += $row['subtotal'];
        }
    }

    $total = $subtotal;
}

if (isset($_POST['saveCheckoutAddress'])) {
    $receiverName = mysqli_real_escape_string($conn, trim($_POST['receiverName'] ?? ($user['firstName'] . ' ' . $user['lastName'])));
    $receiverNo = mysqli_real_escape_string($conn, trim($_POST['receiverNo'] ?? ($user['phoneNum'] ?? '')));
    $street = mysqli_real_escape_string($conn, trim($_POST['street']));
    $brgy = mysqli_real_escape_string($conn, trim($_POST['brgy']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $province = mysqli_real_escape_string($conn, trim($_POST['province']));
    $zip = mysqli_real_escape_string($conn, trim($_POST['zip']));

    $checkAccountSql = "SELECT accountID, addressID FROM account WHERE userID = $userID LIMIT 1";
    $checkAccountResult = mysqli_query($conn, $checkAccountSql);
    $accountRow = mysqli_fetch_assoc($checkAccountResult);

    if (!empty($accountRow['addressID'])) {
        $addressID = (int) $accountRow['addressID'];

        $updateAddressSql = "UPDATE address
                             SET receiverName = '$receiverName',
                                 phoneNum = '$receiverNo',
                                 houseNo = '$street',
                                 barangay = '$brgy',
                                 city = '$city',
                                 province = '$province',
                                 zipCode = '$zip'
                             WHERE addressID = $addressID";
        mysqli_query($conn, $updateAddressSql);
    } 
    else {
        $insertAddressSql = "INSERT INTO address (receiverName, phoneNum, houseNo, barangay, city, province, zipCode)
                              VALUES ('$receiverName', '$receiverNo', '$street', '$brgy', '$city', '$province', '$zip')";
        mysqli_query($conn, $insertAddressSql);

        $newAddressID = mysqli_insert_id($conn);

        $updateAccountSql = "UPDATE account
                             SET addressID = $newAddressID
                             WHERE userID = $userID";
        mysqli_query($conn, $updateAccountSql);
    }

    $_SESSION['toast_message'] = 'Address saved successfully.';
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['saveCheckoutPayment'])) {
    $paymentMethod = mysqli_real_escape_string($conn, trim($_POST['paymentMethod'] ?? 'GCash'));
    $paymentDetails = trim($_POST['paymentDetails'] ?? '');

    $_SESSION['checkout_payment_method'] = $paymentMethod;
    $_SESSION['checkout_payment_label'] = $paymentDetails !== ''
        ? $paymentMethod . ' — ' . $paymentDetails
        : $paymentMethod;

    if ($paymentMethod === 'GCash') {
        $gcashNo = mysqli_real_escape_string($conn, trim($_POST['gcashNumber'] ?? ''));
        $gcashName = mysqli_real_escape_string($conn, trim($_POST['gcashName'] ?? ''));

        if ($gcashNo !== '' && $gcashName !== '') {
            mysqli_query($conn, "UPDATE account
                                 SET gcash_no = '$gcashNo',
                                     gcash_name = '$gcashName'
                                 WHERE userID = $userID");

            $_SESSION['checkout_payment_label'] = 'GCash — ' . $gcashNo . ' (' . $gcashName . ')';
        }
    }

    $_SESSION['toast_message'] = 'Payment method updated.';
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


function updateProductStocks($conn, $items) {
    foreach ($items as $item) {
        $variantID = (int) $item['variantID'];
        $quantity = (int) $item['quantity'];

        $sql = "UPDATE productvariant
                SET stock_quantity = stock_quantity - $quantity
                WHERE variantID = $variantID
                AND stock_quantity >= $quantity";
        mysqli_query($conn, $sql);
    }
}


if (isset($_POST['placeOrder'])) {
    $selectedPaymentMethod = $_SESSION['checkout_payment_method'] ?? 'GCash';

    if (empty($items)) {
        $_SESSION['checkout_toast'] = 'No items selected.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (empty($user['addressID'])) {
        $_SESSION['toast_message'] = "Add shipping address first.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($selectedPaymentMethod === 'GCash' && empty($user['gcash_no'])) {
        $_SESSION['toast_message'] = "Add GCash account first.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($selectedPaymentMethod !== 'GCash' && $selectedPaymentMethod !== 'Cash on Delivery') {
        $_SESSION['checkout_toast'] = 'Invalid payment method.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $orderSql = "INSERT INTO orders (userID, totalAmount, orderDate)
                 VALUES ($userID, $total, NOW())";
    mysqli_query($conn, $orderSql);

    $orderID = mysqli_insert_id($conn);

    foreach ($items as $item) {
        $variantID = (int) $item['variantID'];
        $quantity = (int) $item['quantity'];
        $priceEach = (float) $item['price'];

        if ($user["subscribed"] == 1) {
            $priceEach *= 0.90;
        }

        $orderedItemSql = "INSERT INTO ordereditems (orderID, variantID, quantity, price_each, orderStatus)
                           VALUES ($orderID, $variantID, $quantity, $priceEach, 'Pending')";
        mysqli_query($conn, $orderedItemSql);
    }

    $paymentSql = "INSERT INTO payment (orderID, payment_method, amount, payment_status, paymentDate)
                   VALUES ($orderID, '$selectedPaymentMethod', $total, 'Pending', NOW())";
    mysqli_query($conn, $paymentSql);

    $paymentID = mysqli_insert_id($conn);

    if ($selectedPaymentMethod === 'Cash on Delivery') {
        
        updateProductStocks($conn, $items);
        if (!$isBuyNow && !empty($selectedItems)) {
            $selectedIDs = implode(",", array_map('intval', $selectedItems));
            $deleteCartSql = "DELETE FROM cart
                              WHERE userID = $userID
                              AND cart_itemID IN ($selectedIDs)";
            mysqli_query($conn, $deleteCartSql);
        }

        unset($_SESSION['checkout_selected_items']);
        unset($_SESSION['checkout_payment_method']);
        unset($_SESSION['checkout_payment_label']);

        unset($_SESSION['isBuyNow']);
        unset($_SESSION['buy_now_item']);
        unset($_SESSION['checkout_selected_items']);

        header("Location: payment_success.php?order_id=".$orderID);
        exit;
    }
    else if ($selectedPaymentMethod === 'GCash') {
        $secretKey = getenv('STRIPE_SECRET_KEY');

        $emailResult = mysqli_query($conn, "SELECT email FROM credentials WHERE userID = $userID LIMIT 1");
        $emailRow = mysqli_fetch_assoc($emailResult);
        $billingEmail = $emailRow['email'] ?? '[email protected]';

        $billingName = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? '') !== ''
            ? $user['firstName'] . ' ' . $user['lastName']
            : (($user['receiverName'] ?? '')));

        $billingPhone = trim(($user['accountPhoneNo'] ?? '') !== ''
            ? $user['accountPhoneNo']
            : ($user['phoneNum'] ?? ''));

        $lineItems = [];

        foreach ($items as $item) {
            $itemPrice = (float) $item['price'];

            if ($user["subscribed"] == 1) {
                $itemPrice *= 0.90;
            }

            $lineItems[] = [
                "currency" => "PHP",
                "amount" => (int) round($itemPrice * 100),
                "name" => $item['productName'],
                "quantity" => (int) $item['quantity']
            ];
        }

        $payload = [
            "data" => [
                "attributes" => [
                    "billing" => [
                        "name" => $billingName,
                        "email" => $billingEmail,
                        "phone" => $billingPhone,
                        "address" => [
                            "line1" => $user['houseNo'] ?? '',
                            "line2" => $user['barangay'] ?? '',
                            "city" => $user['city'] ?? 'Manila',
                            "state" => $user['province'] ?? 'Metro Manila',
                            "postal_code" => $user['zipCode'] ?? '1000',
                            "country" => "PH"
                        ]
                    ],
                    "send_email_receipt" => true,
                    "show_description" => true,
                    "show_line_items" => true,
                    "description" => "Order #".$orderID,
                    "line_items" => $lineItems,
                    "payment_method_types" => ["gcash"],
                    "success_url" => $_SESSION['redirectURL'] . "/guest_payment_success.php?order_id=" . $orderID,
                    "cancel_url" => $_SESSION['redirectURL'] . "/GuestCheckout.php?cancelled=1&order_id=" . $orderID
                ]
            ]
        ];

        $ch = curl_init("https://api.paymongo.com/v1/checkout_sessions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "accept: application/json",
            "content-type: application/json",
            "authorization: Basic " . base64_encode($secretKey . ":")
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $curlError = curl_error($ch);
            curl_close($ch);

            mysqli_query($conn, "UPDATE payment
                                 SET payment_status = 'Failed'
                                 WHERE paymentID = $paymentID");

            $_SESSION['checkout_toast'] = 'PayMongo error: ' . $curlError;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        curl_close($ch);

        $data = json_decode($response, true);

        if (!isset($data["data"]["id"]) || !isset($data["data"]["attributes"]["checkout_url"])) {
            mysqli_query($conn, "UPDATE payment
                                 SET payment_status = 'Failed'
                                 WHERE paymentID = $paymentID");

            $_SESSION['checkout_toast'] = 'Failed to create GCash checkout session.';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        $checkoutSessionID = mysqli_real_escape_string($conn, $data["data"]["id"]);
        $checkoutURL = $data["data"]["attributes"]["checkout_url"];

        mysqli_query($conn, "UPDATE payment
                             SET paymongo_checkout_session_id = '$checkoutSessionID'
                             WHERE paymentID = $paymentID");

        header("Location: " . $checkoutURL);
        exit;
    }
}

if (isset($_SESSION['checkout_payment_method']) && $_SESSION['checkout_payment_method'] === 'Cash on Delivery') {
    $selectedPayment = 'Cash on Delivery';
    $selectedPaymentLabel = 'Cash on Delivery';
} 
else {
    $selectedPayment = 'GCash';
    if (!empty($user['gcash_no']) && !empty($user['gcash_name'])) {
        $selectedPaymentLabel = 'GCash — ' . $user['gcash_no'] . ' (' . $user['gcash_name'] . ')';
    } 
    else {
        $selectedPaymentLabel = 'GCash — Not selected yet';
    }
}

//new prod functions
$newProducts = getNewProducts($conn);

//wishlist functions
$wishlistItems = getWishlist($conn, $userID);


//bag function
$openBag = isset($_GET['bag']) && $_GET['bag'] === 'open';

$totalQty = 0;
$totalPrice = 0;
$cartItems = false;

if (isset($_SESSION['userID'])) {
    $cartItems = getBagItems($conn, $userID); 
}

// add to cart function
if (isset($_POST['cartAction']) && isset($_POST['cart_itemID']) && isset($_SESSION['userID'])) {
    $userID = (int) $_SESSION['userID'];
    bagFunction($conn, $userID, $_POST['cartAction'], (int)$_POST['cart_itemID']);
}
else if ($userID == 0 && isset($_SESSION['guest_cart']) && isset($_POST['guestCartAction']) && isset($_POST['variantID'])) {
    bagFunction($conn, 0, $_POST['guestCartAction'], 0, (int)$_POST['variantID']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,500&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="CssFolder/checkout.css">
  <link rel="stylesheet" href="CssFolder/navbar.css">
  <link rel="stylesheet" href="CssFolder/newproduct.css">
  <link rel="stylesheet" href="CssFolder/search.css">
  <link rel="stylesheet" href="CssFolder/BAGPANEL.css">
  <link rel="stylesheet" href="CssFolder/Wish.css">
</head>

<!--MESSAGE KAY ADMIN FROM USR SIDE-->
<?php
  require_once "includes/nav-footer.php";
  showChatbot();
?>

<?php
  require_once "includes/nav-footer.php";
  showLogin();
?>

<script>
  const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
</script>

<body>

<nav class="main-navbar">

  <div class="nav-logo">
    <img src="images/2 HomePage/logo2.png" alt="SG Logo">
  </div>

  <div class="nav-left">
    <a href="HomePage.php">HOME</a>
     <a href="ShopAll.php">SHOP ALL</a>
    <a href="#" id="newBtn" class="nav-link">NEW</a>
    <a href="About.php">ABOUT</a>
    <a href="Blog.php">BLOG</a>
    
  </div>

 <div class="nav-right">
    <div class="nav-icons">
      <div class="search-wrapper">
        <input type="text" placeholder="Search for products..." id="searchInput" autocomplete="off">
        <span id="searchTrigger" class="nav-link-search">
          <i class="fa-solid fa-magnifying-glass"></i>
        </span>

        <div id="searchResults" class="search-results"></div>
      </div>

      
      <span id="wishBtn" class="nav-link-wish"><i class="fa-regular fa-heart"></i></span>
      <span id="bagBtn" class="nav-link-bag"><i class="fa-solid fa-bag-shopping"></i></span>
      <a href="UserProfile.php" onclick="goToProfileOrShowLogin(event)">
        <span id="profileBtn" class="nav-link-user">
          <i class="fa-regular fa-user"></i>
        </span>
      </a>
    </div>
  </div>

</nav>


  <div class="page-wrap">

    <div class="checkout-left">

      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fa-solid fa-location-dot"></i> Delivery Address</div>
          <button type="button" class="edit-btn" onclick="openModal('addr-modal')">Edit</button>
        </div>

        <div class="address-block">
          <div class="address-name" id="displayName">
            <?php echo htmlspecialchars(($user['receiverName'] ?? '')); ?>
          </div>

          <div class="address-detail">
            <span id="displayPhone"><?php echo htmlspecialchars($user['phoneNum'] ?? 'No phone number'); ?></span><br>
            <span id="displayFullAddress">
              <?php
              if (!empty($user['addressID'])) {
                  echo htmlspecialchars(
                      $user['houseNo'] . ', ' .
                      $user['barangay'] . ', ' .
                      $user['city'] . ', ' .
                      $user['province'] . ', ' .
                      $user['zipCode']
                  );
              } 
              else {
                  echo 'No address set yet.';
              }
              ?>
            </span>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fa-solid fa-credit-card"></i> Payment Method</div>
          <button type="button" class="edit-btn" onclick="openModal('payment-modal')">Edit</button>
        </div>

        <div id="displayPayment">
          <div class="payment-chip">
            <span class="chip-dot"></span><?php echo htmlspecialchars($selectedPaymentLabel); ?>
          </div>
        </div>
      </div>

    </div>


    <div class="checkout-right">
      <div class="summary-card">
        <div class="summary-title">Order Summary</div>

        <?php foreach ($items as $item) { ?>
        <div class="product-row">
          <div class="product-img">
            <img src="<?php echo $item['path']; ?>" alt="Soft Glam Lipstick">
          </div>
          <div class="product-info">
            <div class="product-name"><?php echo $item['productName']; ?></div>
            <div class="product-meta">Qty: <?php echo $item['quantity']; ?> · Shade: <?php echo $item['color']; ?></div>
          </div>
          <div class="product-price">
            ₱<?php echo number_format($item['subtotal'], 2); ?>
            <p><?php echo $ewan; ?></p>
          </div>
        </div>
        <?php } ?>

        <hr class="divider">

        <div class="fee-row"><span>Subtotal</span><span>₱<?php echo number_format($subtotal, 2); ?></span></div>
        <div class="fee-row"><span>Shipping</span><span class="free-shipping">FREE</span></div>

        <div class="total-row">
          <span>Total</span>
          <span class="total-amount">₱<?php echo number_format($total, 2); ?></span>
        </div>

        <form method="post" action="">
          <?php foreach ($selectedItems as $id) { ?>
              <input type="hidden" name="selectedItems[]" value="<?php echo $id; ?>">
          <?php } ?>

          <button type="submit" name="placeOrder" class="place-order-btn">Place Order</button>
        </form>

        <div class="secure-note">
          <i class="fa-solid fa-lock"></i> Payments are encrypted &amp; secure
        </div>
      </div>
    </div>

  </div>


  <div class="modal-overlay" id="addr-modal">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">
          <i class="fa-solid fa-location-dot" style="color:#E4879E;margin-right:8px;"></i>Address Details
        </div>
        <button type="button" class="modal-close" onclick="closeModal('addr-modal')">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form method="post">
        <div class="form-row">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="receiverName" value="<?php echo htmlspecialchars(($user['receiverName'])); ?>">
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="receiverNo" value="<?php echo htmlspecialchars($user['phoneNum'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:14px;">
          <label>Street</label>
          <input type="text" name="street" value="<?php echo htmlspecialchars($user['houseNo'] ?? ''); ?>">
        </div>

        <div class="form-group" style="margin-bottom:14px;">
          <label>Barangay</label>
          <input type="text" name="brgy" value="<?php echo htmlspecialchars($user['barangay'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>City</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Province</label>
            <input type="text" name="province" value="<?php echo htmlspecialchars($user['province'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group">
          <label>ZIP Code</label>
          <input type="text" name="zip" style="max-width:120px;" value="<?php echo htmlspecialchars($user['zipCode'] ?? ''); ?>">
        </div>

        <div class="modal-footer">
          <button type="button" class="btn-ghost" onclick="closeModal('addr-modal')">Cancel</button>
          <button type="submit" class="btn-primary" name="saveCheckoutAddress">
            <i class="fa-solid fa-check" style="margin-right:6px;"></i>Save Address
          </button>
        </div>
      </form>
    </div>
  </div>


  <div class="modal-overlay" id="payment-modal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title"><i class="fa-solid fa-credit-card modal-title-icon"></i>Payment Method</div>
      <button type="button" class="modal-close" onclick="closeModal('payment-modal')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form method="post" id="paymentForm">
      <div class="payment-options">
        <div class="payment-option">
          <input type="radio" name="paymentType" id="payGcash" value="GCash" checked onchange="togglePayment()">
          <label for="payGcash"><i class="fa-solid fa-mobile-screen"></i> GCash</label>
        </div>
        <div class="payment-option">
          <input type="radio" name="paymentType" id="payCod" value="Cash on Delivery" onchange="togglePayment()">
          <label for="payCod"><i class="fa-solid fa-hand-holding-dollar"></i> COD</label>
        </div>
      </div>

      <div id="gcashFields">
        <div class="form-group">
          <label>GCash Number</label>
          <input type="text" id="gcashNumber" name="gcashNumber" value="<?php echo htmlspecialchars($user['gcash_no'] ?? ''); ?>" placeholder="09XXXXXXXXX">
        </div>
        <div class="form-group">
          <label>Account Name</label>
          <input type="text" id="gcashName" name="gcashName" value="<?php echo htmlspecialchars($user['gcash_name'] ?? ''); ?>" placeholder="Account Name">
        </div>
      </div>

      <div id="codFields" class="hidden">
        <div class="cod-notice">
          <i class="fa-solid fa-circle-info"></i>
          <div>
            <strong>Cash on Delivery</strong>
            <p>Please prepare the exact amount upon delivery.</p>
          </div>
        </div>
      </div>

      <input type="hidden" name="paymentMethod" id="paymentMethodInput">
      <input type="hidden" name="paymentDetails" id="paymentDetailsInput">

      <div class="modal-footer">
        <button type="button" class="btn-ghost" onclick="closeModal('payment-modal')">Cancel</button>
        <button type="submit" class="btn-primary" name="saveCheckoutPayment">
          <i class="fa-solid fa-check"></i>Confirm Payment
        </button>
      </div>
    </form>
  </div>
</div>

<!-- NEW PRODUCTS OVERLAYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYY-->

<div id="newOverlay">
  <div id="newPanel">

    <div class="new-header">
      <h2>NEW</h2>
      <button id="closeNew">&times;</button>
    </div>

    <?php
      require_once "includes/nav-footer.php";
      showNewProduct($newProducts);
    ?>

  </div>
</div>


<!-- ITOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO AY WISHLIST OVERLAY -->
<div id="wishOverlay">
  <div id="wishPanel">

    <div id="wishMessage">Product added to your bag!</div>

    <div class="wish-header">
      <h2>YOUR WISH LIST</h2>
      <button id="closeWish">&times;</button>
    </div>

    <?php
      require_once "includes/nav-footer.php";
      showWishlist($wishlistItems);
    ?>

  </div>
</div>


<!-- ITOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO AY BAG OVERLAY -->
 <div id="bagOverlay">
  <div id="bagPanel" class="bag-panel">
    <div class="bag-header">
      <h2>YOUR BAG</h2>
      <span id="closeBag" class="close-btn">&times;</span>
    </div>

    <?php
      require_once "includes/nav-footer.php";
      showBag($cartItems, $totalQty, $totalPrice, $userID, $guestCartItems);;
    ?>

  </div>
</div>

<div class="toast" id="toast">
    <i class="fa-solid fa-circle-exclamation"></i>
    <span id="toast-msg">Done!</span>
</div>

<?php if (!empty($toastMessage)) { ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    //showSection('orders', document.querySelector('.nav-item[data-section="orders"]'));
    showToast('<?php echo addslashes($toastMessage); ?>');
});
</script>
<?php } ?>

<script>
  function goToProduct(productID){
    window.location.href = "ProductInfo.php?id=" + productID;
  }
</script>

<script>
function goToCheckout() {
    window.location.href = "Checkout.php";
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    <?php if ($openBag) { ?>
        const bagOverlay = document.getElementById("bagOverlay");
        const bagPanel = document.getElementById("bagPanel");

        if (bagOverlay) bagOverlay.classList.add("open");
        if (bagPanel) bagPanel.classList.add("active");

        syncChatPosition();

        window.history.replaceState({}, document.title, window.location.pathname);
    <?php } ?>
});
</script>

<script>
function toggleBagItem(item, event) {
  if (
    event.target.closest('button') ||
    event.target.closest('form') ||
    event.target.closest('.bag-qty') ||
    event.target.closest('.remove')
  ) {
    return;
  }

  const checkbox = item.querySelector('.bag-check-hidden');
  if (checkbox) {
    checkbox.checked = !checkbox.checked;
    item.classList.toggle('selected', checkbox.checked);
  }
}

function submitCheckoutFromBag() {
  const checkedItems = document.querySelectorAll('.bag-check-hidden:checked');
  const checkoutForm = document.getElementById('checkoutForm');

  checkoutForm.querySelectorAll('input[name="selectedItems[]"]').forEach(input => input.remove());

  if (checkedItems.length === 0) {
    alert('Please select at least one product first.');
    return;
  }

  checkedItems.forEach(item => {
    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'selectedItems[]';
    hiddenInput.value = item.value;
    checkoutForm.appendChild(hiddenInput);
  });

  checkoutForm.submit();
}
</script>

<script>
const products = [
  <?php
    $result = mysqli_query($conn, "SELECT productID, productName FROM products");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "{ name: " . json_encode($row['productName']) . ", link: 'ProductInfo.php?id=" . $row['productID'] . "' },";
    }
  ?>
];
</script>

  <?php
  $checkoutToast = $_SESSION['checkout_toast'] ?? '';
  unset($_SESSION['checkout_toast']);
  ?>

  <?php if (!empty($checkoutToast)) { ?>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-msg');
    if (toast && toastMsg) {
      toastMsg.textContent = "<?php echo addslashes($checkoutToast); ?>";
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 2500);
    }
  });
  </script>
  <?php } ?>

<?php
require_once "includes/navbarFunctions.php";
require_once "includes/nav-footer.php";

$_SESSION['isBlocked'] = isBlocked($conn, $userID);
if ($_SESSION['isBlocked']) {
    showBlocked();
}
?>

<script>
  const isBlocked = <?php echo $_SESSION['isBlocked'] ? 'true' : 'false'; ?>;

  const blockModal = document.getElementById("blockModal");

  console.log("userIsBlocked =", isBlocked);

  if (isBlocked && blockModal) {
    blockModal.classList.add("active");
  }
</script>


  <script src="ScriptFolder/checkout.js"></script>
  <script src="ScriptFolder/navbar.js"></script>
  <script src="ScriptFolder/search.js"></script>
  <script src="ScriptFolder/chatbot.js"></script>
  <script src="ScriptFolder/newproducts.js"></script>
  <script src="ScriptFolder/Wish.js"></script>
  <script src="ScriptFolder/BagPanel.js"></script>

</body>

</html>