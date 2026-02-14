<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('SITE_NAME', 'Jones Mwamba - Portfolio');
define('SITE_URL', 'http://localhost/portfolios');
define('ADMIN_EMAIL', 'jonesmwelwamariamwamba@gmail.com');

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USERNAME', 'jonesmwelwamariamwamba@gmail.com');
define('SMTP_PASSWORD', 'zrynskiexmesgclk');
define('SMTP_FROM_EMAIL', 'jonesmwelwamariamwamba@gmail.com');
define('SMTP_FROM_NAME', 'Jones Mwamba');

define('PHONE', '+260970141621');
define('WHATSAPP', '260970141621');
define('EMAIL', 'jonesmwelwamariamwamba<br>@gmail.com');
define('LOCATION', 'Lusaka, Zambia');

define('GITHUB_URL', 'https://github.com/jones-cpu');
define('LINKEDIN_URL', 'https://www.linkedin.com/in/jones-mwamba');
define('FACEBOOK_URL', 'https://www.facebook.com/jones.mwamba');

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>