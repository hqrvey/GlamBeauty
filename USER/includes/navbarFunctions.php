<?php

function getProducts($conn, $userID, $category) {
    if (!empty($category)) {
        $sql = "SELECT
        p.productID,
        p.productName,
        p.productStatus,
        p.productDesc AS descriptionn,
        pc.categoryName AS category,
        p.price,
        MIN(pi.path) AS filePath,
        MAX(CASE WHEN w.wishID IS NOT NULL THEN 1 ELSE 0 END) AS isWishlisted
    FROM products p
    LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
    LEFT JOIN productvariant pv ON p.productID = pv.productID
    LEFT JOIN productimg pi ON pv.variantID = pi.variantID
    LEFT JOIN wishlist w 
        ON w.productID = p.productID 
        AND w.userID = $userID
    WHERE p.productStatus = 'Active' AND pc.categoryName = '$category'
    GROUP BY 
        p.productID,
        p.productName,
        p.productStatus,
        p.productDesc,
        pc.categoryName,
        p.price
    ORDER BY RAND()";
    }
    else {
        $sql = "SELECT
        p.productID,
        p.productName,
        p.productStatus,
        p.productDesc AS descriptionn,
        pc.categoryName AS category,
        p.price,
        MIN(pi.path) AS filePath,
        MAX(CASE WHEN w.wishID IS NOT NULL THEN 1 ELSE 0 END) AS isWishlisted
    FROM products p
    LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
    LEFT JOIN productvariant pv ON p.productID = pv.productID
    LEFT JOIN productimg pi ON pv.variantID = pi.variantID
    LEFT JOIN wishlist w 
        ON w.productID = p.productID 
        AND w.userID = $userID
    WHERE p.productStatus = 'Active'
    GROUP BY 
        p.productID,
        p.productName,
        p.productStatus,
        p.productDesc,
        pc.categoryName,
        p.price
    ORDER BY RAND()";
    }
    
  return $conn->query($sql);
}

function getNewProducts($conn) {
    return $conn->query("
    SELECT 
        p.productID,
        p.productName,
        p.productDesc,
        MIN(pi.path) AS productImage
    FROM products p
    LEFT JOIN productVariant pv ON p.productID = pv.productID
    LEFT JOIN productImg pi ON pv.variantID = pi.variantID
    WHERE p.productStatus = 'Active'
    GROUP BY p.productID
    ORDER BY p.date_created DESC
    LIMIT 4
    ");
}


function getWishlist($conn, $userID) {
    if (!isset($_SESSION['userID'])) {
        return false;
    } 
    else {
        if (isset($_POST['removeWish'])) {
            if (isset($_SESSION['userID'])) {
                $userID = (int) $_SESSION['userID'];
                $productID = (int) $_POST['productID'];

                mysqli_query($conn, "DELETE FROM wishlist WHERE userID = $userID AND productID = $productID");

                $_SESSION['toast_message'] = "Product removed from wishlist.";
            }

            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }

        $wishlistSql = "
        SELECT 
            w.wishID,
            p.productID,
            p.productName,
            p.productDesc,
            p.price,
            (
                SELECT pi.path
                FROM productImg pi
                INNER JOIN productVariant pv ON pi.variantID = pv.variantID
                WHERE pv.productID = p.productID
                ORDER BY pv.variantID ASC, pi.imgID ASC
                LIMIT 1
            ) AS path
        FROM wishlist w
        INNER JOIN products p ON w.productID = p.productID
        WHERE w.userID = $userID";

        return mysqli_query($conn, $wishlistSql);
    }
}

function getReviews($conn, $category) {
    if (!empty($category)) {
        $reviewSql = "SELECT
        r.reviewID,
        r.rating,
        r.feedback,
        a.firstName,
        a.lastName,
        a.profile_photo,
        pv.color,
        p.productName
        FROM review r
        INNER JOIN ordereditems oi ON r.order_itemID = oi.order_itemID
        INNER JOIN productvariant pv ON oi.variantID = pv.variantID
        INNER JOIN products p ON pv.productID = p.productID
        LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
        LEFT JOIN account a ON r.userID = a.userID
        WHERE pc.categoryName = '$category'
        ORDER BY r.rating DESC
        LIMIT 10";
    }
    else {
        $reviewSql = "SELECT
        r.reviewID,
        r.rating,
        r.feedback,
        a.firstName,
        a.lastName,
        a.profile_photo,
        pv.color,
        p.productName
    FROM review r
    INNER JOIN ordereditems oi ON r.order_itemID = oi.order_itemID
    INNER JOIN productvariant pv ON oi.variantID = pv.variantID
    INNER JOIN products p ON pv.productID = p.productID
    LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
    LEFT JOIN account a ON r.userID = a.userID
    ORDER BY r.rating DESC
    LIMIT 10";
    }
    
return $conn->query($reviewSql);
}

function getBagItems($conn, $userID) {
    $cartSql = "SELECT
    c.cart_itemID,
    c.quantity,
    pv.variantID,
    pv.color,
    p.productID,
    p.productName,
    p.productDesc,
    p.price,
    MIN(pi.path) AS path
FROM cart c
INNER JOIN productvariant pv ON c.variantID = pv.variantID
INNER JOIN products p ON pv.productID = p.productID
LEFT JOIN productimg pi ON pv.variantID = pi.variantID
WHERE c.userID = '$userID' AND p.productStatus = 'Active'
GROUP BY c.cart_itemID
ORDER BY c.cart_itemID DESC";

return $conn->query($cartSql);
}

function bagFunction($conn, $userID, $cartAction, $cartItemID = 0, $variantID = 0) {
    if ($userID > 0) {
        $cartItemID = (int)$cartItemID;

        $checkSql = "SELECT c.quantity, c.variantID, pv.stock_quantity
                     FROM cart c
                     INNER JOIN productvariant pv ON c.variantID = pv.variantID
                     WHERE c.cart_itemID = '$cartItemID' AND c.userID = '$userID'";
        $checkResult = $conn->query($checkSql);

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {
            $cartRow = mysqli_fetch_assoc($checkResult);
            $currentQty = (int)$cartRow['quantity'];
            $stockQty = (int)$cartRow['stock_quantity'];

            if ($cartAction == 'increase') {
                $newQty = $currentQty + 1;

                if ($newQty > $stockQty) {
                    $_SESSION['toast_message'] = "Preferred quantity exceeded the stock.";
                    header("Location: " . $_SERVER['PHP_SELF'] . "?bag=open");
                    exit;
                }

                $conn->query("UPDATE cart SET quantity = '$newQty' WHERE cart_itemID = '$cartItemID' AND userID = '$userID'");
            }

            if ($cartAction == 'decrease') {
                $newQty = $currentQty - 1;
                if ($newQty < 1) $newQty = 1;

                $conn->query("UPDATE cart SET quantity = '$newQty' WHERE cart_itemID = '$cartItemID' AND userID = '$userID'");
            }

            if ($cartAction == 'remove') {
                $conn->query("DELETE FROM cart WHERE cart_itemID = '$cartItemID' AND userID = '$userID'");
                $_SESSION['toast_message'] = "Product removed from bag.";
            }
        }

        $params = $_GET;
        $params['bag'] = 'open';

        header("Location: " . $_SERVER['PHP_SELF'] . '?' . http_build_query($params));
        exit;
    }

    // guest bag
    $variantID = (int)$variantID;
    if (!isset($_SESSION['guest_cart'])) {
        $_SESSION['guest_cart'] = [];
    }

    if (isset($_SESSION['guest_cart'][$variantID])) {
        $stockSql = "SELECT stock_quantity FROM productvariant WHERE variantID = '$variantID'";
        $stockResult = mysqli_query($conn, $stockSql);
        $stockRow = mysqli_fetch_assoc($stockResult);
        $stockQty = (int)($stockRow['stock_quantity'] ?? 0);

        if ($cartAction === 'increase') {
            $newQty = $_SESSION['guest_cart'][$variantID]['quantity'] + 1;

            if ($newQty > $stockQty) {
                $_SESSION['toast_message'] = "Preferred quantity exceeded the stock.";
                header("Location: " . $_SERVER['PHP_SELF'] . "?bag=open");
                exit;
            }

            $_SESSION['guest_cart'][$variantID]['quantity'] = $newQty;
        }

        if ($cartAction === 'decrease') {
            $_SESSION['guest_cart'][$variantID]['quantity']--;

            if ($_SESSION['guest_cart'][$variantID]['quantity'] < 1) {
                $_SESSION['guest_cart'][$variantID]['quantity'] = 1;
            }
        }

        if ($cartAction === 'remove') {
            unset($_SESSION['guest_cart'][$variantID]);
            $_SESSION['toast_message'] = "Product removed from bag.";
        }
    }

    $params = $_GET;
    $params['bag'] = 'open';

    header("Location: " . $_SERVER['PHP_SELF'] . '?' . http_build_query($params));
    exit;
}


function subscribeFunction($conn, $userID, $submitEmail) {
    $storeResult = $conn->query("SELECT * FROM storeinfo LIMIT 1");
    $store = mysqli_fetch_assoc($storeResult);

    if (empty($userID) || $userID <= 0) {
        echo "<script>alert('Please log in first.');</script>";
    } 
    else {
      $result = $conn->query("SELECT email FROM credentials WHERE userID = '$userID'");
      $regEmail = mysqli_fetch_assoc($result);

        $subEmail = trim($submitEmail);

        if (empty($subEmail)) {
            echo "<script>alert('Please enter your email.');</script>";
        } 
        elseif ($regEmail["email"] != $subEmail) {
            echo "<script>alert('Please enter your registered email.');</script>";
        }
        elseif (!filter_var($subEmail, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Please enter a valid email address.');</script>";
        } 
        else {
            $checkSub = $conn->query("SELECT subscribed, userID FROM account WHERE userID = '$userID'");

            if ($checkSub && mysqli_num_rows($checkSub) > 0) {
                $sub = mysqli_fetch_assoc($checkSub);

                if ($sub["subscribed"] == 0) {
                    $mail = include("includes/mailer.php");

                    $storeName = $store['storeName'];
                    $storeEmail = $store['email'];

                    $mail->setFrom($storeEmail, $storeName);
                    $mail->addAddress($subEmail);
                    $mail->Subject = "Glam Beauty Subscription";
                    $mail->isHTML(true);
                    $mail->addEmbeddedImage(__DIR__ . '/../uploads/otpLogo.png', 'logo_cid');
                    $mail->Body = <<<END
                        <div style="margin:0; padding:0; background-color:#f9f4f6; font-family:Arial, sans-serif; color:#333333;">
                            <div style="max-width:600px; margin:0 auto; background-color:#ffffff; padding:40px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;">
                                
                                <img src="cid:logo_cid" alt="{$storeName}" style="width:250px; margin-bottom:25px;">

                                <h2 style="color:#C4516A; margin-bottom:15px; font-size:28px;">Thank You for Subscribing!</h2>

                                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                                    We are pleased to let you know that your subscription to <strong>{$storeName}</strong> has been successfully confirmed.
                                </p>

                                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                                    As a valued subscriber, you will now enjoy an exclusive <strong>10% discount on all products</strong>.
                                </p>

                                <p style="font-size:16px; line-height:1.7; margin-bottom:25px;">
                                    We truly appreciate your support and look forward to providing you with a wonderful shopping experience.
                                </p>

                                <p style="font-size:14px; color:#777777; margin-top:30px;">
                                    Warm regards,<br>
                                    <strong>{$storeName} Team</strong>
                                </p>
                            </div>
                        </div>
                        END;

                    try {
                        $mail->send();
                        $updateSub = $conn->query("UPDATE account SET subscribed = 1 WHERE userID = '$userID'");
                        $_SESSION['toast_message'] = "You are subscribed.";
                        
                        header("Location: " . $_SERVER['PHP_SELF']);
                        exit();
                    } 
                    catch (Exception $e) {
                        die("Activation email cannot be sent: " . $mail->ErrorInfo);
                    }

                    if ($updateSub) {
                        echo "<script>alert('Thank you for subscribing. You now have a 10% discount on all products.');</script>";
                    } else {
                        echo "<script>alert('Something went wrong while subscribing.');</script>";
                    }
                } 
                else {
                    echo "<script>alert('You are already subscribed.');</script>";
                }
            } 
            else {
                echo "<script>alert('Account not found.');</script>";
            }
        }
    }
}

function isBlocked($conn, $userID) {
    $result = $conn->query("SELECT a.isBlocked 
                            FROM credentials c
                            LEFT JOIN account a ON a.userID = c.userID
                            WHERE c.userID = '$userID'");

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if ($user['isBlocked'] == 'blocked') {
            return true;
        }
    }

    return false;
}