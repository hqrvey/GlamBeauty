<?php
session_start();
require_once "includes/connection.php";

$orderID = (int)($_GET['order_id'] ?? 0);
$paymentStatus = 'Pending';
$message = 'Your payment is still being verified.';

if ($orderID <= 0) {
    die("Invalid order.");
}

$paymentQuery = mysqli_query($conn, "
    SELECT p.paymentID, p.payment_status, p.paymongo_checkout_session_id, o.userID
    FROM payment p
    INNER JOIN orders o ON p.orderID = o.orderID
    WHERE p.orderID = $orderID
    LIMIT 1
");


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

if ($paymentQuery && mysqli_num_rows($paymentQuery) > 0) {
    $paymentRow = mysqli_fetch_assoc($paymentQuery);

    $paymentID = (int)$paymentRow['paymentID'];
    $userID = (int)$paymentRow['userID'];
    $paymentStatus = $paymentRow['payment_status'];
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
                
                if (empty($_SESSION['isBuyNow'])) {
                    mysqli_query($conn, "
                        DELETE FROM cart
                        WHERE userID = $userID
                        AND variantID IN (
                            SELECT variantID
                            FROM ordereditems
                            WHERE orderID = $orderID
                        )
                    ");
                }

                unset($_SESSION['isBuyNow']);
                unset($_SESSION['buy_now_item']);
                unset($_SESSION['checkout_selected_items']);
                
                $paymentStatus = 'Paid';
            }
        }
    }
}

if ($paymentStatus === 'Paid') {
    $message = 'Your order has been paid successfully.';
} 
else {
    $message = 'Your payment is still being verified.';
}

$orderID = (int)($_GET['order_id'] ?? 0);

$orderItems = [];
$orderInfo = null;

if ($orderID > 0) {
    $infoSql = "
        SELECT 
            o.orderID,
            o.userID,
            p.payment_method,
            p.payment_status,
            a.gcash_no,
            ad.city
        FROM orders o
        LEFT JOIN payment p ON o.orderID = p.orderID
        LEFT JOIN account a ON o.userID = a.userID
        LEFT JOIN address ad ON a.addressID = ad.addressID
        WHERE o.orderID = $orderID
        LIMIT 1
    ";

    $infoResult = mysqli_query($conn, $infoSql);
    if ($infoResult && mysqli_num_rows($infoResult) > 0) {
        $orderInfo = mysqli_fetch_assoc($infoResult);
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
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Status</title>

  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,500&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="CssFolder/payment.css">

  </style>
</head>
<body>
<?php $isCOD = (($orderInfo['payment_method'] ?? '') === 'Cash on Delivery'); ?>

<div class="overlay" id="overlay">
    <div class="card">
        <div class="image-box">
            <i class="fa-solid <?php echo $isCOD ? 'fa-truck-fast' : 'fa-circle-check'; ?> success-icon"></i>
        </div>

        <h2 class="title"><?php echo $isCOD ? 'ORDER CONFIRMED!' : 'ORDER PLACED!'; ?></h2>
        <pre class="subtitle"><?php echo $isCOD
? "Your order has been placed successfully.\nPlease prepare the exact amount upon delivery."
: "Thank you for your purchase.\nWe'll get it ready for you soon."; ?></pre>

        <div class="order-box">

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
                    <div>
                        <p class="product-name">No order items found</p>
                        <p class="product-desc">Please check the order ID.</p>
                    </div>
                </div>
            <?php } ?>

            <div class="location">
                <i class="fa-solid fa-location-dot location-icon"></i>
                <p>
                    <?php echo htmlspecialchars($orderInfo['city'] ?? 'No city'); ?>
                    ·
                    <?php echo htmlspecialchars($orderInfo['payment_method'] ?? 'No payment method'); ?>
                </p>
            </div>
        </div>

        <a href="HomePage.php">
            <button id="closeBtn" class="btn">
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