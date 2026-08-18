<?php
    session_start();

    $errors = [
        "register" => $_SESSION["register_error"] ?? ""
    ];

    $showSignupOtp = !empty($_SESSION["show_signup_otp"]);

    unset($_SESSION["register_error"]);

    function showError($error) {
        return !empty($error) ? "<p class='error_message'>$error</p>" : "";
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="CssFolder/LoginSignup.css">
    <link rel="stylesheet" href="CssFolder/Terms&Con.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);

            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .modal {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            width: 500px;
            height: auto;
        }

        .modal-body h1{
            font-family: 'Cormorant Garamond', serif;
            text-align: center;
            font-weight: 700;
            color: #1A1218;
            margin-bottom: 10px;
        }

        .modal-body p{
            color: #1A1218;
            font-size: 16px;
            text-align: center;
            margin: 10px 10px;
        }

        .otp-container{
            display: flex;
            justify-content: center;
        }

        .otp-container input{
            font-size: 32px;
            margin: 10px 10px;
            border: 1px solid #ccc;
            border-radius: 8px;

            width: 50px;
            height: 60px;
            text-align: center;
        }

        .otp-container input:focus{
            outline: none;
            border-color: #C4516A;
        }

	    .resend {
            text-align: center;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>

</div>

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
                    <div class="panel-eyebrow">Get started</div>
                    <h1>Create Account</h1>
                    <p class="panel-sub">Join us and start your journey</p>
                </div>

                <?= showError($errors["register"]); ?>

                <form class="auth-form" id="signupFormEl" method="post" action="includes/loginSignupFunction.php">

                    <div class="field-row">
                        <div class="field-group">
                            <label for="Fname">First name</label>
                            <input type="text" id="Fname" name="firstName" value="<?php echo htmlspecialchars($_SESSION['firstName'] ?? ''); ?>" autocomplete="given-name" required>
                        </div>

                        <div class="field-group">
                            <label for="Lname">Last name</label>
                            <input type="text" id="Lname" name="lastName" value="<?php echo htmlspecialchars($_SESSION['lastName'] ?? ''); ?>" autocomplete="family-name" required>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field-group">
                            <label for="bday">Birthday</label>
                            <input type="date" name="birthday" id="bday" value="<?php echo htmlspecialchars($_SESSION['birthday'] ?? ''); ?>" required>
                        </div>

                        <div class="field-group">
                            <label for="sex">Sex</label>
                            <select id="sex" name="sex" required>
                                <option value="" disabled <?php echo empty($_SESSION['sex']) ? 'selected' : ''; ?>>Select</option>
                                <option value="Male" <?php echo (($_SESSION['sex'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo (($_SESSION['sex'] ?? '') === 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo (($_SESSION['sex'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="phone">Phone</label>
                        <input type="tel" name="phoneNo" id="phone" placeholder="09XX XXX XXXX" value="<?php echo htmlspecialchars($_SESSION['phoneNo'] ?? ''); ?>" autocomplete="tel" required>
                    </div>

                    <div class="field-group">
                        <label for="emailCreate">Email address</label>
                        <input type="email" name="email" id="emailCreate" placeholder="you@example.com" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" autocomplete="email"
                            required>
                    </div>

                    <div class="field-group">
                        <label for="username">Username (Optional)</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" autocomplete="family-name">
                    </div>

                    <div class="field-group">
                        <label for="passwordCreate">Password</label>
                        <div class="password-wrap">
                            <input type="password" name="password" id="passwordCreate" autocomplete="new-password" required>
                            <button type="button" class="toggle-pw">Show</button>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="Confirmpassword">Confirm password</label>
                        <div class="password-wrap">
                            <input type="password" name="confirm_password" id="Confirmpassword" autocomplete="new-password" required>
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

                    <div class="remember-row">
                        <label class="checkbox-label">
                            <input type="checkbox" name="terms" value="1" id="termsCheck"
                                <?php echo !empty($_SESSION['terms']) ? 'checked' : ''; ?>>
                            <span class="custom-checkbox"></span>
                            I agree to the
                            <a href="#" class="inline-link" onclick="openModal('terms-modal')">Terms &amp; Conditions</a>
                        </label>
                    </div>
                    <button type="submit" name="register" class="btn-primary">Create Account</button>

                </form>

                <div class="switch-text">
                    Already have an account?
                    <a href="Login.php" class="switch-link">Sign in</a>
                </div>
            </div>
        </div>
    </div>


    <!-- TERMS & CONDITIONS MODAL -->
<div class="modal-overlay" id="terms-modal">
    <div class="modal">

        <div class="modal-header">
            <div class="modal-title">
                <i class="fa-solid fa-file-lines" style="color:#E4879E;margin-right:8px;"></i>
                Terms & Conditions
            </div>

            <button class="modal-close" onclick="closeModal('terms-modal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- SCROLL AREA -->
        <div id="termsContent" class="form-group"
            style="flex:1; overflow-y:auto; margin-bottom:14px; font-size:15px; line-height:1.6;">

            <p><strong>Welcome to Soft Glam!</strong><br>
            By creating an account, you agree to our Terms and Conditions.</p>

            <p><strong>1. Acceptance of Terms</strong><br>
            By accessing or using Soft Glam’s website and services, 
            you agree to comply with these Terms & Conditions.</p>

            <p><strong>2. Eligibility</strong><br>
            You must be at least 18 years old or have parental/guardian 
            consent to place orders on Soft Glam.</p>

            <p><strong>3. Account Responsibility</strong><br>
            If you create an account, you are responsible for maintaining 
            the confidentiality of your login information and for all activity 
            under your account.</p>

            <p><strong>4. Product Information</strong><br>
            Soft Glam strives to provide accurate product information, but details
            such as colors, ingredients, and availability may change without notice.</p>

            <p><strong>5. Ordering & Payment</strong><br>
            Orders are subject to acceptance. Prices and payment terms are displayed at 
            checkout. Soft Glam reserves the right to cancel orders in case of errors or
            stock issues.</p>

            <p><strong>6. Shipping & Delivery</strong><br>
            Delivery times may vary depending on location. Soft Glam is not responsible 
            for delays caused by external carriers or unforeseen circumstances.</p>

            <p><strong>7. Returns & Exchanges</strong><br>
            Defective or damaged products can be returned or exchanged within 7 days of receipt. 
            For hygiene reasons, opened or used products are non-returnable.</p>

            <p><strong>8. Promotions & Discounts</strong><br>
            Discounts, coupons, and promotions are valid only as stated. Soft Glam reserves the 
            right to modify or discontinue promotions at any time.</p>

            <p><strong>9. Limitation of Liability</strong><br>
            Soft Glam is not liable for any direct or indirect damages arising from the use of 
            our products, except where required by law.</p>

            <p><strong>10. Privacy & Data Protection</strong><br>
            Your personal information is collected and used according to our Privacy Policy. 
            We do not sell or share your data with third parties.</p>
        
            <div class="modal-footer" id="termsFooter" style="display:none;">
                <button class="btn-primary"
                    onclick="closeModal('terms-modal')">
                    <i class="fa-solid fa-check" style="margin-right:6px;"></i>I Understand
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal-overlay" id="otpModal" style="<?php echo $showSignupOtp ? 'display:flex;' : 'display:none;'; ?>">
    <div class="modal">
        <div class="modal-header">
            <img src="uploads/otpLogo.png" alt="glambeauty.png" width="450px">
        </div>

        <div class="modal-body">
            <h1>Verification Code</h1>

            <?= showError($errors["register"]); ?>

            <form action="includes/loginSignupFunction.php" method="post">
                <div class="otp-container">
                    <input type="text" name="code1" maxlength="1" class="otp-input" inputmode="numeric">
                    <input type="text" name="code2" maxlength="1" class="otp-input" inputmode="numeric">
                    <input type="text" name="code3" maxlength="1" class="otp-input" inputmode="numeric">
                    <input type="text" name="code4" maxlength="1" class="otp-input" inputmode="numeric">
                    <input type="text" name="code5" maxlength="1" class="otp-input" inputmode="numeric">
                    <input type="text" name="code6" maxlength="1" class="otp-input" inputmode="numeric">
                </div>

                <div style="text-align:center; margin: 10px 0;">
                    <button type="submit" name="resendOtp" class="resend" style="background:none; border:none; color:#007bff; cursor:pointer; text-decoration:underline;">
                            Resend Code
                    </button>
                </div>

                <p>Enter the 6-digit code we've sent to your email.</p>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="verifyOtp" class="btn-primary" onclick="verifyOTP()">Confirm Code</button>
                </div>
            </form>
    </div>
</div>

<script src="ScriptFolder/LoginSignup.js"></script>

</body>
</html>