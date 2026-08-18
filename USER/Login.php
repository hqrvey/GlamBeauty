<?php
    session_start();

    unset($_SESSION["firstName"]);
    unset($_SESSION["lastName"]);
    unset($_SESSION["birthday"]);
    unset($_SESSION["phoneNo"]);
    unset($_SESSION["sex"]);
    unset($_SESSION["email"]);
    unset($_SESSION["username"]);
    unset($_SESSION["terms"]);
    unset($_SESSION["password"]);
    unset($_SESSION["show_signup_otp"]);

    $errors = [
        "login" => $_SESSION["login_error"] ?? ""
    ];
    $activeForm = $_GET["form"] ?? "login";
    unset($_SESSION["login_error"]);

    function showError($error) {
        return !empty($error) ? "<p class='error_message'>$error</p>" : "";
    }


    if (isset($_POST['continueGuest'])) {
        session_unset();

        header("Location: HomePage.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="CssFolder/LoginSignup.css">
</head>



<body>

    <div class="main-container">

    
        <div class="media-side">
            <video autoplay muted loop playsinline>
                <source src="images/1 BG Videos/bgVideoPink.mp4" type="video/mp4">
            </video>

            <div class="overlay-content">
                <div class="brand-logo">
                    <img src="images/2 HomePage/Logo.png" alt="Logo">
                </div>

                <div class="brand-tagline">
                    <span class="tagline-line">Curated for you.</span>
                    <span class="tagline-line accent">Always.</span>
                </div>
            </div>
        </div>

      
        <div class="form-wrapper">

            <div class="form-panel">

                <div class="panel-header">
                    <div class="panel-eyebrow">Welcome back</div>
                    <h1>Sign In</h1>
                    <p class="panel-sub">Enter your credentials to continue</p>
                </div>

                <?= showError($errors["login"]); ?>

                <form class="auth-form" id="loginFormEl" action="includes/loginSignupFunction.php" method="post">

                    <div class="field-group">
                        <label for="email">Username / Email address</label>
                        <input type="text" name="email" id="email" required>
                    </div>

                    <div class="field-group">
                        <div class="label-row">
                            <label for="password">Password</label>
                          
                        </div>
                        <div class="password-wrap">
                            <input type="password" name="password" id="password" required>
                            <button type="button" class="toggle-pw">Show</button>
                        </div>
                    </div>

                    <div class="captcha-box">
                        <div class="captcha-boxin">
                            <canvas id="captchaCanvasSignup"></canvas>
                            <input type="text" name="captcha" id="captchaInputSignup" placeholder="Type the characters" required>
                        </div>
                        <a href="#" id="resendCaptcha" onclick="generateCaptcha()">Resend Captcha</a>
                    </div>


                    <button type="submit" name="login" class="btn-primary">Sign In</button>
                </form>

                <div class="status-msg" id="loginStatus"></div>

                <div class="switch-text">
                    <a href="ForgotPassword.php" class="forgot-link">Forgot password?</a>
                    <br> <br>
                    Don't have an account?
                    <a href="Signup.php" class="switch-link">Create one</a>
                </div>

                <form action="" method="post">
                <div class="guest">
                   <button type="submit" name="continueGuest" class="guest-btn" style="background:none; border:none; cursor:pointer;">
                        Continue as Guest
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <script src="ScriptFolder/LoginSignup.js"></script>

</body>
</html>