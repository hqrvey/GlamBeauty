<?php
    session_start();
    require_once "includes/connection.php";

    if (isset($_POST["verify_otp"])) {
        if (!isset($_SESSION["otp"])) {
            $_SESSION["otp_error"] = "Request OTP first.";
            header("Location: ForgotPassword.php");
            exit();
        }

        $userOtpArray = [
            $_POST["code1"] ?? "",
            $_POST["code2"] ?? "",
            $_POST["code3"] ?? "",
            $_POST["code4"] ?? "",
            $_POST["code5"] ?? "",
            $_POST["code6"] ?? ""
        ];

        if ($userOtpArray == $_SESSION["otp"]) {
            $_SESSION["otp_verified"] = true;
            header("Location: ChangePassword.php");
            exit();
        } 
        else {
            $_SESSION["otp_error"] = "Invalid OTP. Please try again.";
            header("Location: VerifyEmail.php");
            exit();
        }
    }

    if (isset($_POST["resend_otp"])) {
        if (!isset($_SESSION["reset_email"])) {
            $_SESSION["otp_error"] = "Email session not found. Please request OTP again.";
            header("Location: ForgotPassword.php");
            exit();
        }

        $email = $_SESSION["reset_email"];

        $selectUser = "SELECT a.firstName, c.email
                       FROM credentials c
                       LEFT JOIN account a ON a.userID = c.userID
                       WHERE c.email = '$email'
                       LIMIT 1";

        $userResult = mysqli_query($conn, $selectUser);
        $profile = mysqli_fetch_assoc($userResult);

        $selectStore = "SELECT * FROM storeinfo LIMIT 1";
        $storeResult = mysqli_query($conn, $selectStore);
        $store = mysqli_fetch_assoc($storeResult);

        $otp = random_int(100000, 999999);
        $otpArray = str_split((string)$otp);
        $_SESSION["otp"] = $otpArray;

        $mail = include("includes/mailer.php");

        $storeName = $store['storeName'];
        $storeEmail = $store['email'];
        $name = $profile['firstName'] ?: "Customer";

        $mail->setFrom($storeEmail, $storeName);
        $mail->addAddress($email);
        $mail->Subject = "Password Reset Verification Code";
        $mail->isHTML(true);
        $mail->addEmbeddedImage(__DIR__ . '/uploads/otpLogo.png', 'logo_cid');
        $mail->Body = <<<END
            <div style="margin:0; padding:0; background-color:#f9f4f6; font-family:Arial, sans-serif; color:#333333;">
                <div style="max-width:600px; margin:0 auto; background-color:#ffffff; padding:40px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;">
                    
                    <img src="cid:logo_cid" alt="{$storeName}" style="width:250px; margin-bottom:25px;">

                    <h2 style="color:#C4516A; margin-bottom:15px; font-size:28px;">Password Reset Request</h2>

                    <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                        Hi <strong>{$name}</strong>,
                    </p>

                    <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                        We received a request to reset your password for your <strong>{$storeName}</strong> account.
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
                        If you did not request a password reset, you may safely ignore this email.
                    </p>

                    <p style="font-size:14px; color:#777777; margin-top:30px;">
                        Sincerely,<br>
                        <strong>{$storeName} Team</strong>
                    </p>
                </div>
            </div>
        END;

        if ($mail->send()) {

            $_SESSION["otp_success"] = "A new OTP has been sent to your email.";
        } 
        else {
            $_SESSION["otp_error"] = "Failed to resend OTP.";
        }

        header("Location: VerifyEmail.php");
        exit();
    }

    $errors = [
        "otp" => $_SESSION["otp_error"] ?? ""
    ];

    $success = $_SESSION["otp_success"] ?? "";

    unset($_SESSION["otp_error"]);
    unset($_SESSION["otp_success"]);

    function showError($error) {
        return !empty($error) ? "<p class='error_message'>$error</p>" : "";
    }

    function showSuccess($message) {
        return !empty($message) ? "<p class='success_message'>$message</p>" : "";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="CssFolder/ForgotPass.css">
</head>

<body>
    <div class="main-container" id="auth-container">
        <div class="media-side">
            <video autoplay muted loop playsinline>
                <source src="images/1 BG Videos/bgVideoPink.mp4" type="video/mp4">
            </video>

            <div class="overlay-text">
               <img src="images/2 HomePage/Logo.png">
            </div>
        </div>

        <div class="form-side-verify" id="VerificationInput">
            <h1>Enter Verification Code</h1>

            <?= showError($errors["otp"]); ?>
            <?= showSuccess($success); ?>

            <div class="verify-code">
                <form action="" method="post">
                    <div class="verification-inputs">
                        <input type="text" name="code1" maxlength="1" class="code-input">
                        <input type="text" name="code2" maxlength="1" class="code-input">
                        <input type="text" name="code3" maxlength="1" class="code-input">
                        <input type="text" name="code4" maxlength="1" class="code-input">
                        <input type="text" name="code5" maxlength="1" class="code-input">
                        <input type="text" name="code6" maxlength="1" class="code-input">
                    </div>

                    <button type="submit" class="reset-pass-btn" name="verify_otp" id="verifyCodeBtn-forgotPass">
                        Change Password
                    </button>
                    <br><br>

                    <button type="submit" name="resend_otp" style="background:none; border:none; color:#007bff; cursor:pointer; text-decoration:underline;">
                        Resend Code
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="ScriptFolder/ForgotPassword.js"></script>
</body>
</html>