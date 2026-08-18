<?php
    session_start();
    require_once "includes/connection.php";

    if (isset($_POST["update_password"])) {
        if (!isset($_SESSION["otp_verified"]) || $_SESSION["otp_verified"] !== true) {
            var_dump($_SESSION);
            die("Unauthorized access.");
        }

        $new_password = $_POST["password"];
        $confirm_new_password = $_POST["confirm_password"];

        if ($new_password !== $confirm_new_password) {
            $_SESSION["password_error"] = "Passwords do not match. Please try again.";
            header("Location: ChangePassword.php");
            exit();
        }
        else {
            $email = $_SESSION["email"];
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $conn->query("UPDATE credentials SET password='$hash' WHERE email='$email'");

            unset($_SESSION['email']);

            header("Location: Login.php");
            exit();
        }
    }

    $errors = [
        "password" => $_SESSION["password_error"] ?? ""
    ];
    
    unset($_SESSION["otp_error"]);
    unset($_SESSION["password_error"]);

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

            <div class="form-side-changePass" id="change-password-inputs">
                <h1>Reset Password</h1> 

                <?= showError($errors["password"]); ?>
                
                <div class="reset-Password">

                    <form action="" method="post">

                    <div class="password-group">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="New Password">
                        <span class="togglePassword">Show</span>
                    </div>

                    <div class="password-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm Password">
                        <span class="togglePassword">Show</span>
                    </div>

                    <button type="submit" name="update_password" id="savePasswordBtn-forgotPass">Save</button>
                    </form>

                </div>

            </div>
    </div>

    <script src="ScriptFolder/ForgotPassword.js"></script>
</body>
</html>