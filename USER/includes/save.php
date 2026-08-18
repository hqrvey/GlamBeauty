<?php
session_start();

if (isset($_POST['captcha'])) {
    $_SESSION['captcha'] = trim($_POST['captcha']);
    echo "saved: " . $_SESSION['captcha'];
} 
else {
    echo "no received";
}
?>