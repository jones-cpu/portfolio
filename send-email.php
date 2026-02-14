<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request.']); exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    echo json_encode(['success'=>false,'message'=>'Security check failed. Refresh the page and try again.']); exit;
}

$name    = isset($_POST['name'])    ? sanitize_input($_POST['name'])    : '';
$email   = isset($_POST['email'])   ? sanitize_input($_POST['email'])   : '';
$subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
$message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

$errors = [];
if (empty($name))                          $errors[] = 'Name is required.';
if (empty($email)||!validate_email($email)) $errors[] = 'Valid email is required.';
if (empty($subject))                       $errors[] = 'Subject is required.';
if (empty($message))                       $errors[] = 'Message is required.';

if (!empty($errors)) {
    echo json_encode(['success'=>false,'message'=>implode(' ',$errors)]); exit;
}

$pm = __DIR__ . '/vendor/PHPMailer/';
if (!file_exists($pm.'PHPMailer.php')) {
    echo json_encode(['success'=>false,'message'=>'Email system missing. Contact me directly at '.EMAIL]); exit;
}

require_once $pm.'PHPMailer.php';
require_once $pm.'SMTP.php';
require_once $pm.'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress(ADMIN_EMAIL, 'Jones Mwamba');
    $mail->addReplyTo($email, $name);
    $mail->isHTML(true);
    $mail->Subject = 'New Message From Portfolio: ' . $subject;
    $mail->Body = '<!DOCTYPE html><html><head><style>
    body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:20px;}
    .card{background:white;max-width:600px;margin:0 auto;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,.1);}
    .hdr{background:linear-gradient(135deg,#2C5F7C,#1A3A4D);color:white;padding:30px;text-align:center;}
    .body{padding:30px;}.field{background:#f8f9fa;border-left:4px solid #2C5F7C;padding:12px 16px;margin-bottom:16px;border-radius:0 6px 6px 0;}
    .lbl{font-size:12px;color:#888;text-transform:uppercase;}.val{font-size:15px;color:#333;}
    .ftr{text-align:center;padding:20px;color:#aaa;font-size:12px;border-top:1px solid #eee;}
    </style></head><body><div class="card">
    <div class="hdr"><h2>New Contact Form Message</h2></div>
    <div class="body">
    <div class="field"><div class="lbl">From</div><div class="val">'.$name.'</div></div>
    <div class="field"><div class="lbl">Email</div><div class="val">'.$email.'</div></div>
    <div class="field"><div class="lbl">Subject</div><div class="val">'.$subject.'</div></div>
    <div class="field"><div class="lbl">Message</div><div class="val">'.nl2br($message).'</div></div>
    <div class="field"><div class="lbl">Sent At</div><div class="val">'.date('F j, Y \a\t g:i A').'</div></div>
    </div><div class="ftr">Sent from your portfolio website</div>
    </div></body></html>';
    $mail->AltBody = "From: $name\nEmail: $email\nSubject: $subject\nMessage: $message";
    $mail->send();

    // Auto-reply to sender
    $mail->clearAddresses();
    $mail->clearReplyTos();
    $mail->addAddress($email, $name);
    $mail->Subject = 'Thank you for contacting me - Jones Mwamba';
    $mail->Body = '<!DOCTYPE html><html><head><style>
    body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:20px;}
    .card{background:white;max-width:600px;margin:0 auto;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,.1);}
    .hdr{background:linear-gradient(135deg,#2C5F7C,#1A3A4D);color:white;padding:30px;text-align:center;}
    .body{padding:30px;color:#444;line-height:1.7;}
    .quote{background:#f0f7ff;border-left:4px solid #E67E22;padding:12px 16px;border-radius:0 6px 6px 0;margin:20px 0;font-style:italic;}
    .links{background:#f8f9fa;padding:20px;border-radius:8px;margin:20px 0;}
    .links a{color:#2C5F7C;text-decoration:none;display:block;margin-bottom:8px;}
    .sig{margin-top:24px;padding-top:20px;border-top:1px solid #eee;}
    .ftr{text-align:center;padding:20px;color:#aaa;font-size:12px;border-top:1px solid #eee;}
    </style></head><body><div class="card">
    <div class="hdr"><h2>Thank You, '.$name.'!</h2><p>I have received your message</p></div>
    <div class="body">
    <p>Hello <strong>'.$name.'</strong>,</p>
    <p>Thank you for contacting me through my portfolio! I have received your message and will reply as soon as possible — usually within 24 hours.</p>
    <div class="quote">Your message: <strong>"'.$subject.'"</strong></div>
    <p>While you wait, feel free to explore:</p>
    <div class="links">
    🔗 <a href="'.SITE_URL.'">My Portfolio Website</a>
    💻 <a href="'.GITHUB_URL.'">GitHub Projects</a>
    💬 <a href="https://wa.me/'.WHATSAPP.'">WhatsApp Chat</a>
    </div>
    <div class="sig"><strong>Jones Mwamba</strong><br>
    Computer Science Student &amp; Web Developer<br>
    Manda Hill IT Excellent Hub, Lusaka, Zambia<br>
    📞 '.PHONE.' &nbsp;|&nbsp; ✉️ '.EMAIL.'</div>
    </div>
    <div class="ftr">This is an automated reply. Contact me directly at '.EMAIL.'</div>
    </div></body></html>';
    $mail->AltBody = "Hello $name,\n\nThank you for contacting me! I'll reply within 24 hours.\n\nBest regards,\nJones Mwamba\n".PHONE."\n".EMAIL;
    $mail->send();

    $response = ['success'=>true,'message'=>'Message sent! I\'ll get back to you soon. Check your inbox for a confirmation email.'];
} catch (Exception $e) {
    $response = ['success'=>false,'message'=>'Send failed: '.$mail->ErrorInfo.'. Contact me directly at '.EMAIL];
    error_log('Mailer Error: '.$mail->ErrorInfo);
}

echo json_encode($response);
?>