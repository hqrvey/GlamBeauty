<?php
session_start();
include_once "includes/connection.php";
require_once "includes/navbarFunctions.php";

$userID = $_SESSION['userID'];

$toastMessage = $_SESSION['toast_message'] ?? '';
unset($_SESSION['toast_message']);

$result = $conn->query("
    SELECT a.*, c.*, ad.*
    FROM account a
    LEFT JOIN credentials c ON a.userID = c.userID
    LEFT JOIN address ad ON a.addressID = ad.addressID
    WHERE a.userID = '$userID'
");

$user = mysqli_fetch_assoc($result);
$email = $user['email'];
$accountID = $user['accountID'];
$addID = $user['addressID'];
$profilePhoto = !empty($user['profile_photo']) ? $user['profile_photo'] : '';


// update address function
if (isset($_POST["saveAddress"])) {
    $receiverName = trim($_POST["fullName"]);
    $phoneNum = trim($_POST["phoneNum"]);
    $street = trim($_POST["street"]);
    $brgy = trim($_POST["brgy"]);
    $city = trim($_POST["city"]);
    $province = trim($_POST["province"]);
    $zip = trim($_POST["zip"]);

    $_SESSION['active_section'] = 'addresses';

    if (
        empty($receiverName) || empty($phoneNum) || empty($street) ||
        empty($brgy) || empty($city) || empty($province) || empty($zip)
    ) {
        $_SESSION['toast_message'] = 'Please fill in all address fields.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s.'-]{2,100}$/", $receiverName)) {
        $_SESSION['toast_message'] = 'Please enter a valid receiver name.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^(09\d{9}|\+639\d{9})$/", $phoneNum)) {
        $_SESSION['toast_message'] = 'Please enter a valid phone number.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^[a-zA-Z0-9\s.,#'-]{2,100}$/", $brgy)) {
        $_SESSION['toast_message'] = 'Please enter a valid barangay.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s.'-]{2,100}$/", $city)) {
        $_SESSION['toast_message'] = 'Please enter a valid city.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s.'-]{2,100}$/", $province)) {
        $_SESSION['toast_message'] = 'Please enter a valid province.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^\d{4}$/", $zip)) {
        $_SESSION['toast_message'] = 'ZIP code must be exactly 4 digits.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $receiverName = mysqli_real_escape_string($conn, $receiverName);
    $phoneNum = mysqli_real_escape_string($conn, $phoneNum);
    $street = mysqli_real_escape_string($conn, $street);
    $brgy = mysqli_real_escape_string($conn, $brgy);
    $city = mysqli_real_escape_string($conn, $city);
    $province = mysqli_real_escape_string($conn, $province);
    $zip = mysqli_real_escape_string($conn, $zip);

    $insert = $conn->query("INSERT INTO address (receiverName, phoneNum, houseNo, barangay, city, province, zipCode)
                            VALUES ('$receiverName', '$phoneNum', '$street', '$brgy', '$city', '$province', '$zip')");

    if (!$insert) {
        $_SESSION['toast_message'] = 'Failed to save address.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $addressID = mysqli_insert_id($conn);

    $update = $conn->query("UPDATE account SET addressID = '$addressID' WHERE accountID = '$accountID'");

    if ($update) {
        $_SESSION['toast_message'] = 'Shipping address added successfully.';
    } 
    else {
        $_SESSION['toast_message'] = 'Address saved, but failed to link it to account.';
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$addressSql = $conn->query("
    SELECT ad.*
    FROM account a
    LEFT JOIN address ad ON a.addressID = ad.addressID
    WHERE a.userID = '$userID'
");

$address = mysqli_fetch_assoc($addressSql);

if (isset($_POST["deleteAddress"])) {
    $getAddress = $conn->query("SELECT addressID FROM account WHERE accountID = '$accountID'");
    $row = mysqli_fetch_assoc($getAddress);

    if (!empty($row['addressID'])) {
        $addressID = $row['addressID'];

        $conn->query("UPDATE account SET addressID = NULL WHERE accountID = '$accountID'");
        $conn->query("DELETE FROM address WHERE addressID = '$addressID'");

        $_SESSION['active_section'] = 'addresses';
        $_SESSION['toast_message'] = 'Shipping address removed successfully.';

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}


//update profile
if (isset($_POST["saveProfile"])) {
    $username = trim($_POST['username']);
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $phoneNo = trim($_POST['phoneNo']);
    $birthdate = $_POST['birthdate'];
    $sex = trim($_POST['sex']);

    $_SESSION['active_section'] = 'edit-profile';

    if (
        empty($firstName) || empty($lastName) || empty($birthdate) || empty($phoneNo) || empty($email)
    ) {
        $_SESSION['toast_message'] = 'Please fill in all profile fields.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s.'-]{2,50}$/", $firstName)) {
        $_SESSION['toast_message'] = 'Please enter a valid first name.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s.'-]{2,50}$/", $lastName)) {
        $_SESSION['toast_message'] = 'Please enter a valid last name.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['toast_message'] = 'Please enter a valid email address.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!preg_match("/^(09\d{9}|\+639\d{9})$/", $phoneNo)) {
        $_SESSION['toast_message'] = 'Please enter a valid phone number.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $birthDate = new DateTime($birthdate);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;

    if ($age < 18) {
        $_SESSION['toast_message'] = 'You must be at least 18 years old.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }


    if ($username === '') {
            $usernameValue = "NULL";
    } 
    else {
        $usernameValue = "'" . mysqli_real_escape_string($conn, $username) . "'";
    }

    $checkUsername = $conn->query("SELECT userID FROM credentials WHERE username = '" . mysqli_real_escape_string($conn, $usernameValue) . "' AND userID != '$userID'");
    if ($checkUsername && mysqli_num_rows($checkUsername) > 0) {
        $_SESSION['toast_message'] = 'Username is already taken.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $checkEmail = $conn->query("SELECT userID FROM credentials WHERE email = '" . mysqli_real_escape_string($conn, $email) . "' AND userID != '$userID'");
    if ($checkEmail && mysqli_num_rows($checkEmail) > 0) {
        $_SESSION['toast_message'] = 'Email is already in use.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $photoPath = $user['profile_photo'];

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $fileName = $_FILES['photo']['name'];
        $tmpName = $_FILES['photo']['tmp_name'];
        $fileSize = $_FILES['photo']['size'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            if ($fileSize <= 1024 * 1024) {
                if (!is_dir("uploads")) {
                    mkdir("uploads", 0777, true);
                }

                $newFileName = time() . "_" . uniqid() . "." . $ext;
                $photoPath = "uploads/" . $newFileName;

                if (move_uploaded_file($tmpName, $photoPath)) {
                    // optional: delete old photo if it exists
                    if (!empty($user['profile_photo']) && file_exists($user['profile_photo'])) {
                        unlink($user['profile_photo']);
                    }
                }
            }
        }
    }

    $username = mysqli_real_escape_string($conn, $username);
    $firstName = mysqli_real_escape_string($conn, $firstName);
    $lastName = mysqli_real_escape_string($conn, $lastName);
    $email = mysqli_real_escape_string($conn, $email);
    $phoneNo = mysqli_real_escape_string($conn, $phoneNo);
    $birthdate = mysqli_real_escape_string($conn, $birthdate);
    $sex = mysqli_real_escape_string($conn, $sex);
    $photoPath = mysqli_real_escape_string($conn, $photoPath);


    if (!$conn->query("UPDATE credentials
                       SET username = $usernameValue, email = '$email' 
                       WHERE userID = '$userID'")) {
        $_SESSION['toast_message'] = 'Failed to update credentials.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!$conn->query("UPDATE account 
                       SET firstName = '$firstName',
                           lastName = '$lastName',
                           phoneNo = '$phoneNo',
                           birthdate = '$birthdate',
                           sex = '$sex',
                           profile_photo = '$photoPath'
                       WHERE accountID = '$accountID'")) {
        $_SESSION['toast_message'] = 'Failed to update account profile.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $_SESSION['toast_message'] = 'User profile updated successfully.';
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// update gcash
if (isset($_POST["saveGcash"])) {
    $gcashNo = mysqli_real_escape_string($conn, trim($_POST["gcash_no"] ?? ''));
    $gcashName = mysqli_real_escape_string($conn, trim($_POST["gcash_name"] ?? ''));

    if ($gcashNo === '' || $gcashName === '') {
        $_SESSION['active_section'] = 'banks';
        $_SESSION['toast_message'] = 'Please complete your GCash details.';

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $updateGcashSql = "UPDATE account
                       SET gcash_no = '$gcashNo',
                           gcash_name = '$gcashName'
                       WHERE accountID = '$accountID'";

    if (mysqli_query($conn, $updateGcashSql)) {
        $_SESSION['active_section'] = 'banks';
        $_SESSION['toast_message'] = 'GCash account saved successfully.';
    } 
    else {
        $_SESSION['active_section'] = 'banks';
        $_SESSION['toast_message'] = 'Failed to save GCash account.';
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


if (isset($_POST["removeGcash"])) {
    $removeGcashSql = "UPDATE account
                       SET gcash_no = NULL,
                           gcash_name = NULL
                       WHERE accountID = '$accountID'";

    unset($_SESSION['checkout_payment_method']);
    unset($_SESSION['checkout_payment_label']);

    if (mysqli_query($conn, $removeGcashSql)) {
        $_SESSION['active_section'] = 'banks';
        $_SESSION['toast_message'] = 'GCash account removed.';
    } 
    else {
        $_SESSION['active_section'] = 'banks';
        $_SESSION['toast_message'] = 'Failed to remove GCash account.';
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


if (isset($_POST["logout"])) {
    session_unset();

    header("Location: HomePage.php");
    exit();
}


$pendingSql = "SELECT
    o.orderID,
    o.totalAmount,
    oi.orderStatus,
    oi.order_itemID,
    oi.quantity,
    oi.price_each,
    p.productName,
    pv.color,
    pi.path AS filePath
FROM orders o
INNER JOIN ordereditems oi ON o.orderID = oi.orderID
INNER JOIN productvariant pv ON oi.variantID = pv.variantID
INNER JOIN products p ON pv.productID = p.productID
LEFT JOIN productimg pi ON pv.variantID = pi.variantID
WHERE o.userID = '$userID'
AND oi.orderStatus = 'Pending'
ORDER BY o.orderID DESC";

$pending = $conn->query($pendingSql);


$deliverSql = "SELECT
    o.orderID,
    o.totalAmount,
    oi.orderStatus,
    oi.order_itemID,
    oi.variantID,
    oi.quantity,
    oi.price_each,
    p.productName,
    pv.color,
    pi.path AS filePath
FROM orders o
INNER JOIN ordereditems oi ON o.orderID = oi.orderID
INNER JOIN productvariant pv ON oi.variantID = pv.variantID
INNER JOIN products p ON pv.productID = p.productID
LEFT JOIN productimg pi ON pv.variantID = pi.variantID
WHERE o.userID = '$userID'
AND oi.orderStatus = 'Completed'
ORDER BY o.orderID DESC";

$deliver = $conn->query($deliverSql);


$cancelSql = "SELECT
    o.orderID,
    o.totalAmount,
    oi.orderStatus,
    oi.variantID,
    oi.quantity,
    oi.price_each,
    p.productName,
    pv.color,
    pi.path AS filePath
FROM orders o
INNER JOIN ordereditems oi ON o.orderID = oi.orderID
INNER JOIN productvariant pv ON oi.variantID = pv.variantID
INNER JOIN products p ON pv.productID = p.productID
LEFT JOIN productimg pi ON pv.variantID = pi.variantID
WHERE o.userID = '$userID'
AND oi.orderStatus = 'Cancelled'
ORDER BY o.orderID DESC";

$cancel = $conn->query($cancelSql);

if (isset($_POST['buyAgain'])) {
    $variantID = (int) $_POST['variantID'];
    $quantity = (int) $_POST['quantity'];

    if ($variantID > 0 && $quantity > 0) {

        $stockSql = "SELECT stock_quantity FROM productvariant WHERE variantID = $variantID";
        $stockResult = mysqli_query($conn, $stockSql);

        if ($stockResult && mysqli_num_rows($stockResult) > 0) {
            $stockRow = mysqli_fetch_assoc($stockResult);
            $stock = (int) $stockRow['stock_quantity'];

            if ($stock > 0) {
                if ($quantity > $stock) {
                    $quantity = $stock;
                }

                $checkSql = "SELECT cart_itemID, quantity FROM cart WHERE userID = $userID AND variantID = $variantID";
                $checkResult = mysqli_query($conn, $checkSql);

                if ($checkResult && mysqli_num_rows($checkResult) > 0) {
                    $cartRow = mysqli_fetch_assoc($checkResult);
                    $newQty = $cartRow['quantity'] + $quantity;

                    if ($newQty > $stock) {
                        $newQty = $stock;
                    }

                    $cartID = $cartRow['cart_itemID'];
                    mysqli_query($conn, "UPDATE cart SET quantity = $newQty WHERE cart_itemID = $cartID");
                } 
                else {
                    mysqli_query($conn, "INSERT INTO cart (userID, variantID, quantity) VALUES ($userID, $variantID, $quantity)");
                }

                $_SESSION['active_section'] = 'orders';
                $_SESSION['toast_message'] = 'Item added to bag.';
            } 
            else {
                $_SESSION['active_section'] = 'orders';
                $_SESSION['toast_message'] = 'Item is out of stock.';
            }
        } 
        else {
            $_SESSION['active_section'] = 'orders';
            $_SESSION['toast_message'] = 'Variant not found.';
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

//mysqli_query($conn, "UPDATE payment SET payment_status = 'Cancelled' WHERE orderID = $orderID");

if (isset($_POST['cancelOrder'])) {
    $orderItemID = (int) $_POST['order_itemID'];

    if ($orderItemID > 0) {
        $cancelSql = "UPDATE ordereditems oi
                      INNER JOIN orders o ON oi.orderID = o.orderID
                      SET oi.orderStatus = 'Cancelled'
                      WHERE oi.order_itemID = $orderItemID
                      AND o.userID = $userID
                      AND oi.orderStatus = 'Pending'";

        mysqli_query($conn, $cancelSql);

        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'Order cancelled successfully.';
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['submitReview'])) {
    $orderItemID = (int) $_POST['reviewOrderItemID'];
    $rating = (int) $_POST['reviewRating'];
    $feedback = mysqli_real_escape_string($conn, trim($_POST['reviewText']));

    if ($orderItemID <= 0) {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'Invalid order item.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($rating < 1 || $rating > 5) {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'Please select a rating from 1 to 5.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($feedback === '') {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'Please enter your review.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }


    $checkOwnedSql = "SELECT oi.order_itemID
                  FROM ordereditems oi
                  INNER JOIN orders o ON oi.orderID = o.orderID
                  WHERE oi.order_itemID = $orderItemID
                  AND o.userID = $userID
                  AND oi.orderStatus = 'Completed'
                  LIMIT 1";
    $checkOwnedResult = mysqli_query($conn, $checkOwnedSql);

    if (!$checkOwnedResult || mysqli_num_rows($checkOwnedResult) === 0) {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'You can only review your completed orders.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $checkReviewSql = "SELECT reviewID
                       FROM review
                       WHERE userID = $userID
                       AND order_itemID = $orderItemID
                       LIMIT 1";
    $checkReviewResult = mysqli_query($conn, $checkReviewSql);

    if ($checkReviewResult && mysqli_num_rows($checkReviewResult) > 0) {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'You already submitted a review for this item.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $insertReviewSql = "INSERT INTO review (userID, order_itemID, rating, feedback)
                        VALUES ($userID, $orderItemID, $rating, '$feedback')";

    if (mysqli_query($conn, $insertReviewSql)) {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'Review submitted successfully.';
    } else {
        $_SESSION['active_section'] = 'orders';
        $_SESSION['toast_message'] = 'Failed to submit review.';
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// change password function
$activeSection = $_SESSION['active_section'] ?? 'edit-profile';
$activeStep = $_SESSION['active_step'] ?? 'step-email';
$popupMessage = $_SESSION['popup_message'] ?? '';

unset($_SESSION['active_section'], $_SESSION['active_step'], $_SESSION['popup_message']);


$storeInfo = $conn->query("SELECT * FROM storeinfo LIMIT 1");
$store = mysqli_fetch_assoc($storeInfo);

if (isset($_POST["sendEmail"])) {
    $inputEmail = trim($_POST['email']);

    if (!filter_var($inputEmail, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['active_section'] = 'change-pass';
        $_SESSION['active_step'] = 'step-email';
        $_SESSION['toast_message'] = 'Please enter a valid email address.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $checkEmail = $conn->query("
        SELECT c.userID, c.email, a.firstName
        FROM credentials c
        LEFT JOIN account a ON a.userID = c.userID
        WHERE c.userID = '$userID'
        AND c.email = '$inputEmail'
        LIMIT 1
    ");

    $_SESSION['active_section'] = 'change-pass';

    if (mysqli_num_rows($checkEmail) > 0) {
        $user = mysqli_fetch_assoc($checkEmail);

        $otp = random_int(100000, 999999);
        $otpArray = str_split((string)$otp);

        $_SESSION["otp"] = $otpArray;
        $_SESSION["change_pass_email"] = $user["email"];
        $_SESSION["change_pass_userID"] = $user["userID"];

        $mail = include("includes/mailer.php");

        $storeName = $store['storeName'];
        $storeEmail = $store['email'];
        $name = $user['firstName'] ?? 'Customer';
        $email = $user['email'];

        $mail->setFrom($storeEmail, $storeName);
        $mail->addAddress($email);
        $mail->Subject = "Password Change Verification Code";
        $mail->isHTML(true);
        $mail->addEmbeddedImage(__DIR__ . '/uploads/otpLogo.png', 'logo_cid');
        $mail->Body = <<<END
            <div style="margin:0; padding:0; background-color:#f9f4f6; font-family:Arial, sans-serif; color:#333333;">
                <div style="max-width:600px; margin:0 auto; background-color:#ffffff; padding:40px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;">
                    
                    <img src="cid:logo_cid" alt="{$storeName}" style="width:250px; margin-bottom:25px;">

                    <h2 style="color:#C4516A; margin-bottom:15px; font-size:28px;">Password Change Request</h2>

                    <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                        Hi <strong>{$name}</strong>,
                    </p>

                    <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                        We received a request to change your password for your <strong>{$storeName}</strong> account.
                    </p>

                    <p style="font-size:16px; line-height:1.7; margin-bottom:10px;">
                        Please use the verification code below to continue:
                    </p>

                    <div style="margin:25px 0;">
                        <span style="display:inline-block; font-size:32px; font-weight:bold; letter-spacing:10px; color:#C4516A; background-color:#fdf1f4; padding:15px 25px; border-radius:10px;">
                            {$otp}
                        </span>
                    </div>

                    <p style="font-size:15px; line-height:1.7; margin-bottom:15px;">
                        For your security, please do not share this code with anyone.
                    </p>

                    <p style="font-size:15px; line-height:1.7; margin-bottom:25px;">
                        If you did not request a password change, you may safely ignore this email.
                    </p>

                    <p style="font-size:14px; color:#777777; margin-top:30px;">
                        Sincerely,<br>
                        <strong>{$storeName} Team</strong>
                    </p>
                </div>
            </div>
        END;

        try {
            $mail->send();
            $_SESSION['active_step'] = 'step-code';
            $_SESSION['toast_message'] = 'Verification code sent to your email.';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } 
        catch (Exception $e) {
            $_SESSION['active_step'] = 'step-email';
            $_SESSION['toast_message'] = 'Verification code cannot be sent.';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    } 
    else {
        $_SESSION['active_step'] = 'step-email';
        $_SESSION['toast_message'] = 'Email not found. Please try again.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

if (isset($_POST["resendCode"])) {
    $_SESSION['active_section'] = 'change-pass';

    if (!isset($_SESSION["change_pass_email"]) || !isset($_SESSION["change_pass_userID"])) {
        $_SESSION['active_step'] = 'step-email';
        $_SESSION['toast_message'] = 'Please request a verification code first.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $email = $_SESSION["change_pass_email"];
    $userID = $_SESSION["change_pass_userID"];

    $getUser = $conn->query("
        SELECT a.firstName, c.email
        FROM credentials c
        LEFT JOIN account a ON a.userID = c.userID
        WHERE c.userID = '$userID'
        LIMIT 1
    ");

    if (!$getUser || mysqli_num_rows($getUser) == 0) {
        $_SESSION['active_step'] = 'step-email';
        $_SESSION['toast_message'] = 'User not found.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $user = mysqli_fetch_assoc($getUser);

    $otp = random_int(100000, 999999);
    $otpArray = str_split((string)$otp);
    $_SESSION["otp"] = $otpArray;

    $mail = include("includes/mailer.php");

    $storeName = $store['storeName'];
    $storeEmail = $store['email'];
    $name = $user['firstName'] ?? 'Customer';

    $mail->setFrom($storeEmail, $storeName);
    $mail->addAddress($email);
    $mail->Subject = "Password Change Verification Code";
    $mail->isHTML(true);
    $mail->addEmbeddedImage(__DIR__ . '/uploads/otpLogo.png', 'logo_cid');
    $mail->Body = <<<END
        <div style="margin:0; padding:0; background-color:#f9f4f6; font-family:Arial, sans-serif; color:#333333;">
            <div style="max-width:600px; margin:0 auto; background-color:#ffffff; padding:40px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;">
                
                <img src="cid:logo_cid" alt="{$storeName}" style="width:2500px; margin-bottom:25px;">

                <h2 style="color:#C4516A; margin-bottom:15px; font-size:28px;">Password Change Request</h2>

                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                    Hi <strong>{$name}</strong>,
                </p>

                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                    We received a request to change your password for your <strong>{$storeName}</strong> account.
                </p>

                <p style="font-size:16px; line-height:1.7; margin-bottom:10px;">
                    Please use the verification code below to continue:
                </p>

                <div style="margin:25px 0;">
                    <span style="display:inline-block; font-size:32px; font-weight:bold; letter-spacing:10px; color:#C4516A; background-color:#fdf1f4; padding:15px 25px; border-radius:10px;">
                        {$otp}
                    </span>
                </div>

                <p style="font-size:15px; line-height:1.7; margin-bottom:15px;">
                    For your security, please do not share this code with anyone.
                </p>

                <p style="font-size:15px; line-height:1.7; margin-bottom:25px;">
                    If you did not request a password change, you may safely ignore this email.
                </p>

                <p style="font-size:14px; color:#777777; margin-top:30px;">
                    Sincerely,<br>
                    <strong>{$storeName} Team</strong>
                </p>
            </div>
        </div>
    END;

    try {
        $mail->send();
        $_SESSION['active_step'] = 'step-code';
        $_SESSION['toast_message'] = 'A new verification code has been sent.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } 
    catch (Exception $e) {
        $_SESSION['active_step'] = 'step-code';
        $_SESSION['toast_message'] = 'Failed to resend code.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

if (isset($_POST["verify"])) {
    $_SESSION['active_section'] = 'change-pass';

    if (!isset($_SESSION["otp"])) {
        $_SESSION['active_step'] = 'step-email';
        $_SESSION['toast_message'] = 'Request OTP first.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $userOtpArray = [
        $_POST["code1"],
        $_POST["code2"],
        $_POST["code3"],
        $_POST["code4"],
        $_POST["code5"],
        $_POST["code6"]
    ];

    if ($userOtpArray != $_SESSION["otp"]) {
        $_SESSION['active_step'] = 'step-code';
        $_SESSION['toast_message'] = 'Incorrect OTP!';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } 
    else {
        $_SESSION['active_step'] = 'step-newpass';
        $_SESSION['toast_message'] = 'OTP verified successfully.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

if (isset($_POST["saveNewPassword"])) {
    $_SESSION['active_section'] = 'change-pass';
    $_SESSION['active_step'] = 'step-newpass';

    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    if (empty($newPassword) || empty($confirmPassword)) {
        $_SESSION['toast_message'] = 'Please fill in both password fields.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        $_SESSION['toast_message'] = 'Passwords do not match.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (strlen($newPassword) < 8) {
        $_SESSION['toast_message'] = 'Password must be at least 8 characters.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $userID = $_SESSION['change_pass_userID'];
    $conn->query("UPDATE credentials SET password = '$hashedPassword' WHERE userID = '$userID'");

    unset($_SESSION['otp'], 
            $_SESSION['change_pass_email'], 
            $_SESSION['change_pass_userID']);

    $_SESSION['active_section'] = 'change-pass';
    $_SESSION['active_step'] = 'step-email';
    $_SESSION['toast_message'] = 'Password changed successfully.';

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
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
    <title>My Account</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,500&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="CssFolder/UserProfile.css">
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
                <a href="UserProfile.php"><span id="profileBtn" class="nav-link-user active"><i
                            class="fa-regular fa-user"></i></span></a>
            </div>
        </div>
    </nav>


    <div class="wrap">

        <div class="sidebar">
            <div class="sid-card">
                <div class="avatar-wrap">
                    <?php if (!empty($user['profile_photo'])) { ?>
                        <img src="<?php echo $user['profile_photo']; ?>" class="preview" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                    <?php } else { ?>
                        <i class="fa-regular fa-image" id="form-photo-icon"></i>
                    <?php } ?>
                </div>
                <div>
                    <div class="user-name"><?php echo $user['firstName'] . " " . $user['lastName'] ?></div>
                    <div class="user-handle"><?php echo $user['username'] ?></div>
                </div>
            </div>

            <div class="nav-card">
                <div class="nav-section-label">My Account</div>
                <div class="nav-item active" data-section="edit-profile" onclick="showSection('edit-profile',this)">
                    <i class="fa-regular fa-user"></i> Edit Profile
                </div>
                <div class="nav-item" data-section="banks" onclick="showSection('banks',this)">
                    <i class="fa-regular fa-credit-card"></i> Payment Methods
                </div>
                <div class="nav-item" data-section="addresses" onclick="showSection('addresses',this)">
                    <i class="fa-solid fa-location-dot"></i> Addresses
                </div>
                <div class="nav-item" data-section="change-pass" onclick="showSection('change-pass',this)">
                    <i class="fa-solid fa-lock"></i> Change Password
                </div>

                <div class="nav-divider"></div>
                <div class="nav-section-label">My Purchase</div>
                <div class="nav-item" data-section="orders" onclick="showSection('orders',this)">
                    <i class="fa-solid fa-bag-shopping"></i> My Orders
                </div>

                <div class="nav-divider"></div>
                <div class="nav-logout" id="logoutBtn">
                    <i class="fa-solid fa-right-from-bracket"></i> Log Out
                </div>
            </div>
        </div>
        
        <div class="main">

            <!-- Edit Profile -->
            <div class="content-area visible" id="edit-profile">
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">My Profile</div>
                        <div class="section-sub">Manage and protect your account</div>
                    </div>
                    
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="profile-layout">
                            <div class="profile-form-col">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username" value="<?php echo $user['username']; ?>" placeholder="Username">
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" value="<?php echo $user['email']; ?>" readonly>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" name="firstName" value="<?php echo $user['firstName']; ?>" placeholder="First name">
                                    </div>
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" name="lastName" value="<?php echo $user['lastName']; ?>" placeholder="Last name">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" name="phoneNo" value="<?php echo $user['phoneNo']; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Date of Birth</label>
                                        <input type="date" name="birthdate" value="<?php echo $user['birthdate']; ?>">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Sex</label>
                                        <div class="radio-row" style="padding:10px 0;">
                                            <label class="radio-opt">
                                                <input type="radio" name="sex" value="Female" <?php echo ($user['sex'] == 'Female') ? 'checked' : ''; ?> readonly> Female
                                            </label>
                                            <label class="radio-opt">
                                                <input type="radio" name="sex" value="Male" <?php echo ($user['sex'] == 'Male') ? 'checked' : ''; ?> readonly> Male
                                            </label>
                                            <label class="radio-opt">
                                                <input type="radio" name="sex" value="Other" <?php echo ($user['sex'] == 'Other') ? 'checked' : ''; ?> readonly> Other
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div style="display:flex;gap:10px;margin-top:8px;">
                                    <button type="submit" name="saveProfile" class="btn-primary">
                                        Save Changes
                                    </button>
                                    <button type="button" class="btn-ghost">Cancel</button>
                                </div>
                            </div>

                            <div class="profile-photo-col">
                                <div class="photo-panel">
                                    <div class="photo-slot" id="form-photo-slot"
                                        onclick="document.getElementById('form-photo-input').click()"
                                        title="Click to upload photo">

                                        <?php if (!empty($user['profile_photo'])) { ?>
                                            <img src="<?php echo $user['profile_photo']; ?>" class="preview" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                        <?php } else { ?>
                                            <i class="fa-regular fa-image" id="form-photo-icon"></i>
                                        <?php } ?>

                                        <input type="file" name="photo" id="form-photo-input" accept="image/*" onchange="handlePhotoUpload(event)" hidden>
                                    </div>

                                    <div class="photo-hint">Click to upload</div>

                                    <button type="button" class="btn-primary" style="width:100%;font-size:12px;padding:9px;"
                                        onclick="document.getElementById('form-photo-input').click()">
                                        <i class="fa-solid fa-upload" style="margin-right:5px;"></i>Select Photo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="content-area" id="banks">
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">Payment Methods</div>
                        <div class="section-sub">Manage your GCash account</div>
                    </div>

                    <div class="payment-section-header">
                        <div class="payment-section-title">
                            <i class="fa-solid fa-mobile-screen-button"></i> GCash
                        </div>
                        <button type="button" class="action-btn primary" onclick="openModal('gcash-modal')">
                            <i class="fa-solid fa-plus" style="margin-right:4px;"></i>
                            <?php echo (!empty($user['gcash_no']) ? 'Edit GCash' : 'Link GCash'); ?>
                        </button>
                    </div>

                    <?php if (!empty($user['gcash_no']) && !empty($user['gcash_name'])) { ?>
                        <div class="bank-row">
                            <div class="pay-logo-slot"><i class="fa-solid fa-mobile-screen-button"></i></div>
                            <div class="bank-info">
                                <div class="bank-num"><?php echo htmlspecialchars($user['gcash_no']); ?></div>
                                <div class="bank-type">
                                    GCash · <?php echo htmlspecialchars($user['gcash_name']); ?>
                                </div>
                            </div>

                            <form method="post" onsubmit="return confirm('Remove this GCash account?');">
                                <button type="submit" name="removeGcash" class="action-btn danger">
                                    <i class="fa-solid fa-trash-can" style="margin-right:4px;"></i>Remove
                                </button>
                            </form>
                        </div>
                    <?php } 
                    else { ?>
                        <div class="bank-row">
                            <div class="pay-logo-slot"><i class="fa-solid fa-mobile-screen-button"></i></div>
                            <div class="bank-info">
                                <div class="bank-num">No GCash account linked yet</div>
                                <div class="bank-type">Add your GCash details for faster checkout</div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Addresses -->
            <div class="content-area" id="addresses">
                <div class="section">
                    <div class="section-header flex">
                        <div>
                            <div class="section-title">My Addresses</div>
                            <div class="section-sub">Manage your delivery addresses</div>
                        </div>
                        <button class="action-btn primary" onclick="openModal('addr-modal')">
                            <i class="fa-solid fa-plus" style="margin-right:4px;"></i>Edit Address
                        </button>
                    </div>

                    <?php if (!empty($address['addressID'])) { ?>
                        <div class="addr-block">
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                                <div class="addr-name">
                                    <?php echo $address['receiverName']; ?>
                                    <span class="default-tag">Default</span>
                                </div>
                                <div style="display:flex;gap:8px;">
                                    <form action="" method="post" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                        <button type="submit" name="deleteAddress" class="action-btn danger">
                                            <i class="fa-solid fa-trash-can" style="margin-right:4px;"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="addr-detail">
                                <i class="fa-solid fa-phone" style="color:#E4879E;margin-right:5px;"></i>
                                <?php echo $address['phoneNum']; ?><br>

                                <i class="fa-solid fa-location-dot" style="color:#E4879E;margin-right:5px;"></i>
                                <?php echo $address['houseNo']; ?>,
                                <?php echo $address['barangay']; ?>,
                                <?php echo $address['city']; ?>,
                                <?php echo $address['province']; ?>,
                                <?php echo $address['zipCode']; ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Change Password -->
            <!-- Change Passwordddd bago  -->
            <div class="content-area" id="change-pass">
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">Change Password</div>
                        <div class="section-sub">We'll send a verification code to your email</div>
                    </div>

                    <!-- Email -->
                    
                    <div class="pass-step" id="step-email">
                        <div class="pass-icon"><i class="fa-regular fa-envelope"></i></div>
                        <div class="pass-title">Verify your email</div>
                        <div class="pass-desc">Enter the email address on your account and we'll send you a 6-digit code to reset
                            your password.</div>
                        <form action="" method="post">
                        <div class="pass-input-wrap">
                            <input type="email" name="email" placeholder="your@email.com" id="pass-email">
                            <button type="submit" name="sendEmail" class="btn-primary" style="width:100%;">
                                <i class="fa-solid fa-paper-plane" style="margin-right:6px;"></i>Send Verification Code
                            </button>
                        </div>
                        </form>
                    </div>

                    <!--  Verif Code -->
                    <div class="pass-step" id="step-code" style="display:none;">
                        <div class="pass-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="pass-title">Enter verification code</div>
                        <div class="pass-desc">We sent a 6-digit code to your email. Please enter it below.</div>
                        <div class="pass-input-wrap">
                            <form action="" method="post">
                                <div class="otp-row">
                                    <input type="text" name="code1" class="otp-input" maxlength="1">
                                    <input type="text" name="code2" class="otp-input" maxlength="1">
                                    <input type="text" name="code3" class="otp-input" maxlength="1">
                                    <input type="text" name="code4" class="otp-input" maxlength="1">
                                    <input type="text" name="code5" class="otp-input" maxlength="1">
                                    <input type="text" name="code6" class="otp-input" maxlength="1">
                                </div>
                                <button type="submit" name="verify" class="btn-primary" style="width:100%;margin-top:10px;">
                                    <i class="fa-solid fa-check" style="margin-right:6px;"></i>Verify Code
                                </button>
                                <button type="submit" name="resendCode" class="btn-ghost" style="width:100%;margin-top:8px;">
                                    Resend Code
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- New Pass -->
                    <div class="pass-step" id="step-newpass" style="display:none;">
                        <div class="pass-icon"><i class="fa-solid fa-lock"></i></div>
                        <div class="pass-title">Set new password</div>
                        <div class="pass-desc">Your identity has been verified. You can now set a new password.</div>

                        <form action="" method="post" class="pass-input-wrap">
                            <div style="position:relative;margin-bottom:10px;">
                                <input type="password" name="newPassword" placeholder="New password" id="new-pass" style="padding-right:40px;">
                                <i class="fa-regular fa-eye toggle-eye" onclick="togglePass('new-pass', this)"></i>
                            </div>

                            <div style="position:relative;margin-bottom:10px;">
                                <input type="password" name="confirmPassword" placeholder="Confirm new password" id="confirm-pass" style="padding-right:40px;">
                                <i class="fa-regular fa-eye toggle-eye" onclick="togglePass('confirm-pass', this)"></i>
                            </div>

                            <button type="submit" name="saveNewPassword" class="btn-primary" style="width:100%;">
                                <i class="fa-solid fa-floppy-disk" style="margin-right:6px;"></i>Save New Password
                            </button>
                        </form>
                    </div>

                </div>
            </div>


            <!-- My Orders -->
            <div class="content-area" id="orders">
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">My Orders</div>
                        <div class="section-sub">Track and manage your purchases</div>
                    </div>

                    <div class="tab-row">
                        <button class="tab-btn active" data-tab="all" onclick="filterOrders('all',this)">All</button>
                        <button class="tab-btn" data-tab="pending" onclick="filterOrders('pending',this)">Pending</button>
                        <button class="tab-btn" data-tab="delivered"onclick="filterOrders('delivered',this)">Completed</button>
                        <button class="tab-btn" data-tab="cancelled"onclick="filterOrders('cancelled',this)">Cancelled</button>
                    </div>

                    <!-- ORDER CARDS — hardcoded sample data -->
                    <div id="orders-list">

                        <!-- Order 1 — To Pay -->
                        <?php while($row = mysqli_fetch_assoc($pending)) { ?>
                            <div class="order-card" data-status="pending">
                                <div class="order-card-header">
                                    <span class="order-id">Order #SG-<?php echo $row['orderID']; ?></span>
                                    <span class="order-badge badge-pay">
                                        <i class="fa-solid fa-clock"></i> Pending
                                    </span>
                                </div>

                                <div class="order-item-row">
                                    <div class="order-img">
                                        <img src="<?php echo $row['filePath']; ?>" alt="<?php echo $row['productName']; ?>">
                                    </div>

                                    <div class="order-item-info">
                                        <div class="order-item-name"><?php echo $row['productName']; ?></div>
                                        <div class="order-item-variant">Shade: <?php echo $row['color']; ?></div>
                                        <div class="order-item-qty">x<?php echo $row['quantity']; ?></div>
                                    </div>

                                    <div class="order-item-price">₱<?php echo $row['price_each']; ?></div>
                                </div>

                                <div class="order-card-footer">
                                    <span class="order-total">Total: <strong>₱<?php echo $row['totalAmount']; ?></strong></span>
                                    <div style="display:flex;gap:8px;">

                                        <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                            <input type="hidden" name="order_itemID" value="<?php echo $row['order_itemID']; ?>">
                                            <button type="submit" name="cancelOrder" class="action-btn danger">Cancel</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- Order 4 — Completed -->
                        <?php while($row = mysqli_fetch_assoc($deliver)) { ?>
                            <div class="order-card" data-status="delivered">
                                <div class="order-card-header">
                                    <span class="order-id">Order #SG-<?php echo $row['orderID']; ?></span>
                                    <span class="order-badge badge-done"><i class="fa-solid fa-circle-check"></i>
                                    Completed</span>
                                </div>

                                <div class="order-item-row">
                                    <div class="order-img">
                                        <img src="<?php echo $row['filePath']; ?>" alt="<?php echo $row['productName']; ?>">
                                    </div>

                                    <div class="order-item-info">
                                        <div class="order-item-name"><?php echo $row['productName']; ?></div>
                                        <div class="order-item-variant">Shade: <?php echo $row['color']; ?></div>
                                        <div class="order-item-qty">x<?php echo $row['quantity']; ?></div>
                                    </div>

                                    <div class="order-item-price">₱<?php echo $row['price_each']; ?></div>
                                </div>

                                <div class="order-card-footer">
                                    <span class="order-total">Total: <strong>₱<?php echo $row['totalAmount']; ?></strong></span>
                                    <div style="display:flex;gap:8px;">
                                        <button
                                        type="button"
                                        class="action-btn primary"
                                        data-orderitemid="<?php echo $row['order_itemID']; ?>"
                                        data-productname="<?php echo htmlspecialchars($row['productName'], ENT_QUOTES); ?>"
                                        data-variant="Shade: <?php echo htmlspecialchars($row['color'], ENT_QUOTES); ?>"
                                        data-image="<?php echo htmlspecialchars($row['filePath'], ENT_QUOTES); ?>"
                                        onclick="openReviewModal(this)">
                                        Write a Review
                                        </button>

                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="variantID" value="<?php echo $row['variantID']; ?>">
                                            <input type="hidden" name="quantity" value="<?php echo $row['quantity']; ?>">
                                            <button type="submit" name="buyAgain" class="action-btn outline">
                                                Buy Again
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- Order 5 — Cancelled -->
                        <?php while($row = mysqli_fetch_assoc($cancel)) { ?>
                            <div class="order-card" data-status="cancelled">
                                <div class="order-card-header">
                                    <span class="order-id">Order #SG-<?php echo $row['orderID']; ?></span>
                                    <span class="order-badge badge-cancel"><i class="fa-solid fa-circle-xmark"></i>
                                    Cancelled</span>
                                </div>

                                <div class="order-item-row">
                                    <div class="order-img">
                                        <img src="<?php echo $row['filePath']; ?>" alt="<?php echo $row['productName']; ?>">
                                    </div>

                                    <div class="order-item-info">
                                        <div class="order-item-name"><?php echo $row['productName']; ?></div>
                                        <div class="order-item-variant">Shade: <?php echo $row['color']; ?></div>
                                        <div class="order-item-qty">x<?php echo $row['quantity']; ?></div>
                                    </div>

                                    <div class="order-item-price">₱<?php echo $row['price_each']; ?></div>
                                </div>

                                <div class="order-card-footer">
                                    <span class="order-total">Total: <strong>₱<?php echo $row['totalAmount']; ?></strong></span>
                                    <div style="display:flex;gap:8px;">
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="variantID" value="<?php echo $row['variantID']; ?>">
                                            <input type="hidden" name="quantity" value="<?php echo $row['quantity']; ?>">
                                            <button type="submit" name="buyAgain" class="action-btn outline">
                                                Buy Again
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    </div><!-- end #orders-list -->
                </div>
            </div>

        </div>
    </div>

    <!-- GCASH MODAL -->
    <div class="modal-overlay" id="gcash-modal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">
                    <i class="fa-solid fa-mobile-screen-button" style="color:#E4879E;margin-right:8px;"></i>GCash Details
                </div>
                <button type="button" class="modal-close" onclick="closeModal('gcash-modal')">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form method="post">
                <div class="form-group" style="margin-bottom:14px;">
                    <label>GCash Number</label>
                    <input type="text" name="gcash_no" maxlength="11"
                        value="<?php echo htmlspecialchars($user['gcash_no'] ?? ''); ?>"
                        placeholder="09XXXXXXXXX">
                </div>

                <div class="form-group" style="margin-bottom:14px;">
                    <label>Account Name</label>
                    <input type="text" name="gcash_name"
                        value="<?php echo htmlspecialchars($user['gcash_name'] ?? ''); ?>"
                        placeholder="Full Name">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-ghost" onclick="closeModal('gcash-modal')">Cancel</button>
                    <button type="submit" class="btn-primary" name="saveGcash">
                        <i class="fa-solid fa-check" style="margin-right:6px;"></i>Save GCash
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ADDRESS MODAL -->
    <div class="modal-overlay" id="addr-modal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title"><i class="fa-solid fa-location-dot"
                        style="color:#E4879E;margin-right:8px;"></i>Address Details</div>
                <button class="modal-close" onclick="closeModal('addr-modal')"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
                <form action="" method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input name="fullName" type="text" value="<?php echo $address['receiverName']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input name="phoneNum" type="text" value="<?php echo $address['phoneNum']; ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:14px;">
                    <label>Street</label>
                    <input type="text" name="street" value="<?php echo !empty($address['addressID']) ? $address['houseNo'] : ''; ?>">
                </div>

                <div class="form-group" style="margin-bottom:14px;">
                    <label>Barangay</label>
                    <input type="text" name="brgy" value="<?php echo !empty($address['addressID']) ? $address['barangay'] : ''; ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" value="<?php echo !empty($address['addressID']) ? $address['city'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Province</label>
                        <input type="text" name="province" value="<?php echo !empty($address['addressID']) ? $address['province'] : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>ZIP Code</label>
                    <input type="text" name="zip" style="max-width:120px;" value="<?php echo !empty($address['addressID']) ? $address['zipCode'] : ''; ?>">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-ghost" onclick="closeModal('addr-modal')">Cancel</button>
                    <button type="submit" class="btn-primary" name="saveAddress">
                        <i class="fa-solid fa-check" style="margin-right:6px;"></i>Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- REVIEW MODAL -->
    <div class="modal-overlay" id="review-modal">
        <div class="modal">
            <div class="modal-header">
            <div class="modal-title">
                <i class="fa-solid fa-star" style="color:#E4879E;margin-right:8px;"></i>Write a Review
            </div>
            <button class="modal-close" type="button" onclick="closeModal('review-modal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
            </div>

            <form method="post">
            <input type="hidden" name="reviewOrderItemID" id="reviewOrderItemID">
            <input type="hidden" name="reviewRating" id="reviewRating">

            <div style="display:flex;gap:14px;align-items:center;margin-bottom:18px;padding:12px;background:#FFF0F4;border-radius:12px;border:1.5px solid #ffc3cf;">
                <div style="width:54px;height:54px;border-radius:10px;background:#fff;border:1.5px solid #ffc3cf;display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;">
                <img id="reviewProductImg" src="" alt="Product" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div>
                <div id="reviewProductName" style="font-size:13px;font-weight:600;color:#2a1520;"></div>
                <div id="reviewProductVariant" style="font-size:12px;color:#b47283;margin-top:2px;"></div>
                </div>
            </div>

            <label style="font-size:12px;font-weight:600;color:#b47283;display:block;margin-bottom:6px;">Your Rating</label>
            <div class="star-row" id="star-row">
                <i class="fa-solid fa-star" data-v="1"></i>
                <i class="fa-solid fa-star" data-v="2"></i>
                <i class="fa-solid fa-star" data-v="3"></i>
                <i class="fa-solid fa-star" data-v="4"></i>
                <i class="fa-solid fa-star" data-v="5"></i>
            </div>

            <label style="font-size:12px;font-weight:600;color:#b47283;display:block;margin:14px 0 6px;">Your Review</label>
            <textarea class="review-textarea" name="reviewText" id="reviewText" placeholder="Share your experience with this product..."></textarea>

            <div class="modal-footer">
                <button type="button" class="btn-ghost" onclick="closeModal('review-modal')">Cancel</button>
                <button type="submit" name="submitReview" class="btn-primary">
                <i class="fa-solid fa-paper-plane" style="margin-right:6px;"></i>Submit Review
                </button>
            </div>
            </form>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast" id="toast">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span id="toast-msg">Done!</span>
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

<!-- LOGOUT MODAL -->
<div class="modal-overlay" id="logoutModal">
    <div class="modal-box">
        <form action="" method="post">
            <div class="modal-icon"><i class="fa-solid fa-lock"></i></div>
            <h3 class="modal-title">Log out?</h3>
            <p class="modal-message">Are you sure you want to log out of your account?</p>
            <div class="modal-actions">
                <button class="btn-cancel" id="cancelLogout">Cancel</button>
                <button class="btn-logout" name="logout" id="confirmLogout">Log Out</button>
            </div>
        </form>
    </div>
</div>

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

<?php if (!empty($toastMessage)) { ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    //showSection('orders', document.querySelector('.nav-item[data-section="orders"]'));
    showToast('<?php echo addslashes($toastMessage); ?>');
});
</script>
<?php } ?>

<script>
function showPassStep(stepId) {
    document.querySelectorAll('#change-pass .pass-step').forEach(step => {
        step.style.display = 'none';
    });

    const activeStep = document.getElementById(stepId);
    if (activeStep) {
        activeStep.style.display = 'flex';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const activeSection = '<?php echo $activeSection; ?>';
    const activeStep = '<?php echo $activeStep; ?>';
    const popupMessage = '<?php echo addslashes($popupMessage); ?>';

    const navEl = document.querySelector('.nav-item[data-section="' + activeSection + '"]');
    showSection(activeSection, navEl);

    if (activeSection === 'change-pass') {
        showPassStep(activeStep);
    }

    if (popupMessage) {
        alert(popupMessage);
    }
});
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

<script src="ScriptFolder/ProfileNav.js"></script>
<script src="ScriptFolder/reviews.js"></script>
<script src="ScriptFolder/navbar.js"></script>
<script src="ScriptFolder/scrollAnimation.js"></script>
<script src="ScriptFolder/newproducts.js"></script>
<script src="ScriptFolder/search.js"></script>
<script src="ScriptFolder/LoginSignup.js"></script>
<script src="ScriptFolder/Wish.js"></script>
<script src="ScriptFolder/BagPanel.js"></script>
<script src="ScriptFolder/ChangePass.js"></script>
<script src="ScriptFolder/chatbot.js"></script>

</body>
</html>