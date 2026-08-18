<?php
session_start();
require_once "includes/connection.php";

$orderID = (int)($_GET['order_id'] ?? 0);

if ($orderID <= 0) {
    die("Invalid order.");
}

function updateStocks($conn, $orderID) {
    $orderID = (int)$orderID;

    $itemsQuery = mysqli_query($conn, "
        SELECT variantID, quantity
        FROM ordereditems
        WHERE orderID = $orderID
    ");

    if ($itemsQuery) {
        while ($item = mysqli_fetch_assoc($itemsQuery)) {
            $variantID = (int)$item['variantID'];
            $quantity = (int)$item['quantity'];

            mysqli_query($conn, "
                UPDATE productvariant
                SET stock_quantity = stock_quantity - $quantity
                WHERE variantID = $variantID
                AND stock_quantity >= $quantity
            ");
        }
    }
}

$paymentStatus = 'Pending';
$paymentMethod = '';
$checkoutSessionID = '';
$message = 'Your payment is still being verified.';

$paymentQuery = mysqli_query($conn, "
    SELECT 
        p.paymentID,
        p.payment_status,
        p.payment_method,
        p.paymongo_checkout_session_id
    FROM payment p
    WHERE p.orderID = $orderID
    LIMIT 1
");

if (!$paymentQuery || mysqli_num_rows($paymentQuery) === 0) {
    die("Payment record not found.");
}

$paymentRow = mysqli_fetch_assoc($paymentQuery);

$paymentID = (int)$paymentRow['paymentID'];
$paymentStatus = $paymentRow['payment_status'];
$paymentMethod = $paymentRow['payment_method'] ?? '';
$checkoutSessionID = $paymentRow['paymongo_checkout_session_id'] ?? '';

if ($paymentStatus !== 'Paid' && $checkoutSessionID !== '') {
    $secretKey = getenv('STRIPE_SECRET_KEY');

    $ch = curl_init("https://api.paymongo.com/v1/checkout_sessions/" . $checkoutSessionID);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "accept: application/json",
        "authorization: Basic " . base64_encode($secretKey . ":")
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if (!$curlError && $response) {
        $data = json_decode($response, true);

        $checkoutStatus = $data['data']['attributes']['status'] ?? '';
        $payments = $data['data']['attributes']['payments'] ?? [];
        $isPaid = false;

        if ($checkoutStatus === 'succeeded') {
            $isPaid = true;
        }

        if (!$isPaid && is_array($payments)) {
            foreach ($payments as $pay) {
                $payStatus = $pay['attributes']['status'] ?? '';
                if ($payStatus === 'paid' || $payStatus === 'succeeded') {
                    $isPaid = true;
                    break;
                }
            }
        }

        if ($isPaid) {
            mysqli_query($conn, "
                UPDATE payment
                SET payment_status = 'Paid',
                    paymentDate = NOW()
                WHERE paymentID = $paymentID
            ");

            updateStocks($conn, $orderID);

            if (empty($_SESSION['isBuyNow']) && !empty($_SESSION['checkout_selected_items'])) {
                foreach ($_SESSION['checkout_selected_items'] as $variantID) {
                    $variantID = (int)$variantID;
                    unset($_SESSION['guest_cart'][$variantID]);
                }
            }
            
            unset($_SESSION['isBuyNow']);
            unset($_SESSION['buy_now_item']);
            unset($_SESSION['checkout_selected_items']);

            $paymentStatus = 'Paid';
        }
    }
}

if ($paymentStatus === 'Paid') {
    $message = 'Your payment has been received successfully.';
}
else {
    $message = 'Your payment is still being verified.';
}

$orderInfo = null;
$orderItems = [];

$infoSql = "
    SELECT 
        o.orderID,
        oi.orderStatus,
        p.payment_method,
        p.payment_status,
        g.fullName,
        g.email,
        g.phoneNo,
        g.address
    FROM orders o
    LEFT JOIN payment p ON o.orderID = p.orderID
    LEFT JOIN guestorders g ON o.orderID = g.orderID
    LEFT JOIN ordereditems oi ON o.orderID = oi.orderID
    WHERE o.orderID = $orderID
    LIMIT 1
";

$infoResult = mysqli_query($conn, $infoSql);
if ($infoResult && mysqli_num_rows($infoResult) > 0) {
    $orderInfo = mysqli_fetch_assoc($infoResult);
} else {
    die("Guest order info not found.");
}

$itemsSql = "
    SELECT
        oi.order_itemID,
        oi.quantity,
        oi.price_each,
        p.productName,
        pv.color
    FROM ordereditems oi
    INNER JOIN productvariant pv ON oi.variantID = pv.variantID
    INNER JOIN products p ON pv.productID = p.productID
    WHERE oi.orderID = $orderID
    ORDER BY oi.order_itemID ASC
";

$itemsResult = mysqli_query($conn, $itemsSql);
if ($itemsResult) {
    while ($row = mysqli_fetch_assoc($itemsResult)) {
        $orderItems[] = $row;
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guest Payment Status</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,500&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="CssFolder/payment.css">
</head>
<body>

<?php $isPaid = (($orderInfo['payment_status'] ?? '') === 'Paid'); ?>

<div class="overlay" id="overlay">
    <div class="card">
        <div class="image-box">
            <i class="fa-solid <?php echo $isPaid ? 'fa-circle-check' : 'fa-clock'; ?> success-icon"></i>
        </div>

        <h2 class="title"><?php echo $isPaid ? 'PAYMENT SUCCESSFUL!' : 'PAYMENT PENDING'; ?></h2>
        <pre class="subtitle"><?php echo htmlspecialchars($message); ?></pre>

        <div class="order-box">

            <div class="order-item">
                <div class="product-info">
                    <p class="product-name"><?php echo htmlspecialchars($orderInfo['fullName'] ?? 'Guest Customer'); ?></p>
                    <p class="product-desc"><?php echo htmlspecialchars($orderInfo['email'] ?? ''); ?></p>
                    <p class="product-desc"><?php echo htmlspecialchars($orderInfo['phoneNo'] ?? ''); ?></p>
                </div>
            </div>

            <?php if (!empty($orderItems)) { ?>
                <?php foreach ($orderItems as $item) { ?>
                    <div class="order-item">
                        <div class="product-info">
                            <p class="product-name"><?php echo htmlspecialchars($item['productName']); ?></p>
                            <p class="product-desc">
                                <?php echo htmlspecialchars($item['color']); ?> · Qty: <?php echo (int)$item['quantity']; ?>
                            </p>
                        </div>
                        <p class="price">₱<?php echo number_format($item['price_each'] * $item['quantity'], 2); ?></p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="order-item">
                    <div class="product-info">
                        <p class="product-name">No order items found</p>
                        <p class="product-desc">Please check the order ID.</p>
                    </div>
                </div>
            <?php } ?>

            <div class="location">
                <i class="fa-solid fa-location-dot location-icon"></i>
                <p>
                    <?php echo htmlspecialchars($orderInfo['address'] ?? 'No address'); ?>
                    ·
                    <?php echo htmlspecialchars($orderInfo['payment_method'] ?? 'No payment method'); ?>
                </p>
            </div>
        </div>

        <a href="HomePage.php">
            <button id="closeBtn" class="btn" type="button">
                <i class="fa-solid fa-bag-shopping"></i> Continue Shopping
            </button>
        </a>
    </div>
</div>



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

</body>
</html>