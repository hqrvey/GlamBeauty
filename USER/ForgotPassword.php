<?php
    session_start();
    require_once "includes/connection.php";

    $storeInfo = $conn->query("SELECT * FROM storeinfo LIMIT 1");
    $store = mysqli_fetch_assoc($storeInfo);

    if (isset($_POST["send_email"])) {
        $email = $_POST["email"];

        $_SESSION["reset_email"] = $email;

        $result = $conn->query("SELECT * FROM credentials WHERE email='$email'");
        if (mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            $userID = $user_data["userID"];
            $result = $conn->query("SELECT * FROM account WHERE userID ='$userID'");
            $profile = mysqli_fetch_assoc($result);

            $otp = random_int(100000, 999999);
            $otpArray = str_split((string)$otp);
            $_SESSION["otp"] = $otpArray;
            
            $_SESSION["email"] = $email;
            $_SESSION["otp_verified"] = false;
            
            $mail = include("includes/mailer.php");

            $storeName = $store['storeName'];
            $storeEmail = $store['email'];
            $name = $profile['firstName'];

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

            try {
                $mail->send();
                $_SESSION["otp_error"] = "Verification code sent to your email.";
                header("Location: VerifyEmail.php");
                exit();
            } 
            catch (Exception $e) {
                die("Verification code cannot be sent: " . $mail->ErrorInfo);
            }
        }
        else {
            $_SESSION["otp_error"] = "Email not found. Please try again.";
        }
    }
    
    $emailValue = $_SESSION["email"] ?? $_POST["email"] ?? "";

    $errors = [
        "otp" => $_SESSION["otp_error"] ?? ""
    ];
    unset($_SESSION["otp_error"]);

    function showError($error) {
        return !empty($error) ? "<p class='error_message'>$error</p>" : "";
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
                <!--<source src="images/1 BG Videos/video1.mp4" type="video/mp4">-->
                <source src="images/1 BG Videos/bgVideoPink.mp4" type="video/mp4">
            </video>

            <div class="overlay-text">
               <img src="images/2 HomePage/Logo.png">
            </div>
        </div>

            <div class="form-side" id="forgotForm">
                <h1>Forgot Password?</h1>
                <h4 id="forUser">Please enter your email address.</h4>
                <h4>We will send you a verification code to securely reset your password.</h4>

                <?= showError($errors["otp"]); ?>

                <form class="auth-form-create" action="" method="post">
                    <div class="input-group">
                        <input type="email" name="email" value="<?= htmlspecialchars($emailValue); ?>" id="email" placeholder="Email*" required>
                    </div>

                    <button type="submit" name="send_email" class="main-btn">SEND CODE</button>
                </form>

                <a href="Login.php" class="home">Back to Login</a>
            </div>
    </div>

    <script src="ScriptFolder/ForgotPassword.js"></script>
</body>
</html>