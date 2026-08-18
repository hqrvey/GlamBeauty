<?php

session_start();
require_once "connection.php";

$storeInfo = $conn->query("SELECT * FROM storeinfo LIMIT 1");
$store = mysqli_fetch_assoc($storeInfo);

$adminInfo = $conn->query("SELECT * FROM adminprofile LIMIT 1");
$admin = mysqli_fetch_assoc($adminInfo);

    function check_login($conn) {
        if (isset($_SESSION["userID"])) {
            $id = $_SESSION["userID"];

            $result = $conn->query("SELECT * FROM users WHERE userID = '$id'");
            if ($result && mysqli_num_rows($result) > 0) {
                $user_data = mysqli_fetch_assoc($result);
                return $user_data;
            }
        }
    }

    if (isset($_POST["login"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];
        $captcha = $_POST["captcha"];

        $adminEmail = $admin['email'];
        $adminUsername = $admin['username'];
        $adminPassword = $admin['password'];

        if (!empty($email) && !empty($password)) {
            if ((($email == $adminEmail || $email == $adminUsername) && $password == $adminPassword) && $captcha == $_SESSION['captcha']) {
                header("Location: ../../ADMIN/dashboard.php");
                exit();
            }
            else if ($captcha != $_SESSION['captcha']) {
                $_SESSION["login_error"] = "Incorrect captcha.";

                header("Location: ../Login.php");
                exit();
            }

            $result = $conn->query("SELECT * FROM credentials c
                                    LEFT JOIN account a ON a.userID = c.userID
                                    WHERE c.email = '$email' OR c.username = '$email'");

            if (mysqli_num_rows($result) > 0) {
                $user_data = mysqli_fetch_assoc($result);

                if ($user_data["isBlocked"] == 'blocked') {
                    $_SESSION["login_error"] = "Your account has been blocked.";

                    header("Location: ../Login.php");
                    exit();
                }

                if ($user_data["activation_hash"] != NULL) {
                    $_SESSION["login_error"] = "Please activate your account first.";

                    header("Location: ../Login.php");
                    exit();
                }
                else if (password_verify($password, $user_data["password"])) {

                    if (!isset($_SESSION['captcha']) || $captcha !== $_SESSION['captcha']) {
                        $_SESSION["login_error"] = "Incorrect captcha.";

                        header("Location: ../Login.php");
                        exit();
                    }
                    else {
                        session_unset();
                        $_SESSION["userID"] = $user_data["userID"];

                        header("Location: ../HomePage.php");
                        exit();
                    }
                    
                }
                else {
                    $_SESSION["login_error"] = "Incorrect email or password.";
                }
            } 
            else {
                $_SESSION["login_error"] = "Incorrect email or password.";
            }
        }
        else {
            $_SESSION["login_error"] = "Please enter your email and password.";
        }
        
        header("Location: ../Login.php");
        exit();
    }

    if (isset($_POST["register"])) {
        $firstName = trim($_POST["firstName"]);
        $lastName = trim($_POST["lastName"]);
        $birthday = trim($_POST["birthday"]);
        $phoneNo = trim($_POST["phoneNo"]);
        $sex = trim($_POST["sex"]);
        $email = trim($_POST["email"]);
        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);
        $confirm_password = trim($_POST["confirm_password"]);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $terms = isset($_POST['terms']) ? 1 : 0;
        $captcha = trim($_POST["captcha"]);

        $_SESSION["firstName"] = $firstName;
        $_SESSION["lastName"] = $lastName;
        $_SESSION["birthday"] = $birthday;
        $_SESSION["phoneNo"] = $phoneNo;
        $_SESSION["sex"] = $sex;
        $_SESSION["email"] = $email;
        $_SESSION["username"] = $username;
        $_SESSION["password"] = $hash;
        $_SESSION["terms"] = $terms ?? '';

        $token = hash("sha256", bin2hex(random_bytes(16)));

        if (!isset($terms)) {
            $_SESSION["register_error"] = "Please agree to the terms and conditions.";

            header("Location: ../Signup.php");
            exit();
        }

        $birthDate = new DateTime($birthday);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;

        if (!isset($birthday)) {
            $_SESSION["register_error"] = "Please enter your birthdate.";

            header("Location: ../Signup.php");
            exit();
        }
        else {
            if ($age < 18) {
                $_SESSION["register_error"] = "You must be at least 18 years old.";

                header("Location: ../Signup.php");
                exit();
            }
        }
        
        if (!isset($sex)) {
            $_SESSION["register_error"] = "Please select your sex orientation.";

            header("Location: ../Signup.php");
            exit();
        }

        if (strlen($phoneNo) != 11) {
            $_SESSION["register_error"] = "Please enter a valid phone number.";

            header("Location: ../Signup.php");
            exit();
        }

        if ($username === '') {
            $usernameValue = "NULL";
        } 
        else {
            $usernameValue = "'" . mysqli_real_escape_string($conn, $username) . "'";
        }

        $_SESSION["usernameValue"] = $usernameValue;

        if (strlen($password) < 8) {
            $_SESSION["register_error"] = "Password must be at least 8 characters.";

            header("Location: ../Signup.php");
            exit();
        }

        $checkUsername = $conn->query("SELECT * FROM credentials WHERE username =$usernameValue");
        if (mysqli_num_rows($checkUsername) > 0) {
            $_SESSION["register_error"] = "Username already taken.";

            header("Location: ../Signup.php");
            exit();
        }

        $checkEmail = $conn->query("SELECT * FROM credentials WHERE email='$email'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $_SESSION["register_error"] = "Email already exist.";
        }
        else {
            if ($password !== $confirm_password) {
                $_SESSION["register_error"] = "Password no not match.";
                header("Location: ../Signup.php");
                exit();
            } 
            else {
                if (isset($_SESSION['captcha']) || $userCaptcha == $_SESSION['captcha']) {

                    $mail = include("mailer.php");

                    $otp = random_int(100000, 999999);
                    $otpArray = str_split((string)$otp);
                    $_SESSION["otp"] = $otpArray;

                    $storeName = $store['storeName'];
                    $storeEmail = $store['email'];

                    $mail->setFrom($storeEmail, $storeName);
                    $mail->addAddress($email);
                    $mail->Subject = "Account Activation Verification Code";
                    $mail->isHTML(true);
                    $mail->addEmbeddedImage(__DIR__ . '/../uploads/otpLogo.png', 'logo_cid');
                    $mail->Body = <<<END
                        <div style="margin:0; padding:0; background-color:#f9f4f6; font-family:Arial, sans-serif; color:#333333;">
                            <div style="max-width:600px; margin:0 auto; background-color:#ffffff; padding:40px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;">
                                
                                <img src="cid:logo_cid" alt="{$storeName}" style="width:250px; margin-bottom:25px;">

                                <h2 style="color:#C4516A; margin-bottom:15px; font-size:28px;">Account Activation</h2>

                                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                                    Hi <strong>{$firstName}</strong>,
                                </p>

                                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                                    Thank you for creating an account with <strong>{$storeName}</strong>.
                                </p>

                                <p style="font-size:16px; line-height:1.7; margin-bottom:10px;">
                                    Please use the verification code below to activate your account:
                                </p>

                                <div style="margin:25px 0;">
                                    <span style="display:inline-block; font-size:32px; font-weight:bold; letter-spacing:10px; color:#C4516A; background-color:#fdf1f4; padding:15px 25px; border-radius:10px;">
                                        {$otp}
                                    </span>
                                </div>

                                <p style="font-size:15px; line-height:1.7; margin-bottom:15px;">
                                    Enter this code on the verification page to complete your account activation.
                                </p>

                                <p style="font-size:15px; line-height:1.7; margin-bottom:25px;">
                                    If you did not create this account, you may safely ignore this email.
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
                        $_SESSION["show_signup_otp"] = true;
                        $_SESSION["signup_email"] = $email;
                        $_SESSION["register_error"] = "Your account has been created. Please check your email to verify your account.";

                        header("Location: ../Signup.php");
                        exit();
                    } 
                    catch (Exception $e) {
                        $_SESSION["register_error"] = "Activation email cannot be sent.";
                        header("Location: ../Signup.php");
                        exit();
                    }
                }
                else {
                    $_SESSION["register_error"] = "Incorrect captcha.";
                }
            }
        }

        header("Location: ../Signup.php");
        exit();
    }


if (isset($_POST["verifyOtp"])) {
    $firstName = mysqli_real_escape_string($conn, $_SESSION["firstName"]);
    $lastName = mysqli_real_escape_string($conn, $_SESSION["lastName"]);
    $birthday = mysqli_real_escape_string($conn, $_SESSION["birthday"]);
    $phoneNo = mysqli_real_escape_string($conn, $_SESSION["phoneNo"]);
    $sex = mysqli_real_escape_string($conn, $_SESSION["sex"]);
    $email = mysqli_real_escape_string($conn, $_SESSION["email"]);
    $usernameValue = $_SESSION["usernameValue"];
    $password = mysqli_real_escape_string($conn, $_SESSION["password"]);

    if (!isset($_SESSION["otp"])) {
        $_SESSION["show_signup_otp"] = true;
        $_SESSION['register_error'] = 'Request OTP first.';
        header("Location: ../Signup.php");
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
        $_SESSION["show_signup_otp"] = true;
        $_SESSION['register_error'] = 'Incorrect OTP!';
        header("Location: ../Signup.php");
        exit;
    }
    else {
        $result = $conn->query("INSERT INTO credentials (username, email, password) VALUES ($usernameValue, '$email', '$password')");

        if (!$result) {
            die("Credentials insert failed: " . $conn->error);
        }

        $userID = $conn->insert_id;

        $accountResult = $conn->query("INSERT INTO account (userID, firstName, lastName, addressID, phoneNo, birthdate, sex) VALUES ('$userID', '$firstName', '$lastName', NULL, '$phoneNo', '$birthday', '$sex')");

        if (!$accountResult) {
            die("Account insert failed: " . $conn->error);
        }
        unset($_SESSION["show_signup_otp"], $_SESSION["otp"]);
        header("Location: ../Login.php");
        exit;
    }
}

if (isset($_POST["resendOtp"])) {

    if (!isset($_SESSION["signup_email"])) {
        $_SESSION['toast_message'] = 'Please request a verification code first.';
        header("Location: ../Signup.php");
        exit;
    }

    $email = $_SESSION["signup_email"];

    $otp = random_int(100000, 999999);
    $otpArray = str_split((string)$otp);
    $_SESSION["otp"] = $otpArray;

    $mail = include("mailer.php");

    $storeName = $store['storeName'];
    $storeEmail = $store['email'];

    $mail->setFrom($storeEmail, $storeName);
    $mail->addAddress($email);
    $mail->Subject = "Account Activation Verification Code";
    $mail->isHTML(true);
    $mail->addEmbeddedImage(__DIR__ . '/../uploads/otpLogo.png', 'logo_cid');
    $mail->Body = <<<END
        <div style="margin:0; padding:0; background-color:#f9f4f6; font-family:Arial, sans-serif; color:#333333;">
            <div style="max-width:600px; margin:0 auto; background-color:#ffffff; padding:40px 30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;">
                
                <img src="cid:logo_cid" alt="{$storeName}" style="width:250px; margin-bottom:25px;">

                <h2 style="color:#C4516A; margin-bottom:15px; font-size:28px;">Account Activation</h2>

                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                    Hi <strong>{$firstName}</strong>,
                </p>

                <p style="font-size:16px; line-height:1.7; margin-bottom:15px;">
                    Thank you for creating an account with <strong>{$storeName}</strong>.
                </p>

                <p style="font-size:16px; line-height:1.7; margin-bottom:10px;">
                    Please use the verification code below to activate your account:
                </p>

                <div style="margin:25px 0;">
                    <span style="display:inline-block; font-size:32px; font-weight:bold; letter-spacing:10px; color:#C4516A; background-color:#fdf1f4; padding:15px 25px; border-radius:10px;">
                        {$otp}
                    </span>
                </div>

                <p style="font-size:15px; line-height:1.7; margin-bottom:15px;">
                    Enter this code on the verification page to complete your account activation.
                </p>

                <p style="font-size:15px; line-height:1.7; margin-bottom:25px;">
                    If you did not create this account, you may safely ignore this email.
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
        $_SESSION["show_signup_otp"] = true;
        $_SESSION['register_error'] = 'A new verification code has been sent.';
        header("Location: ../Signup.php");
        exit;
    } 
    catch (Exception $e) {
        $_SESSION["show_signup_otp"] = true;
        $_SESSION['register_error'] = 'Failed to resend code.';
        header("Location: ../Signup.php");
        exit;
    }
}