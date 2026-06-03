<?php

date_default_timezone_set('Asia/Bangkok');

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require 'db.php';
require 'mail_config.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

$otp = random_int(100000, 999999);

$expiresAt = date(
    'Y-m-d H:i:s',
    strtotime('+5 minutes')
);

$conn->query("DELETE FROM admin_otp");

$conn->query("
INSERT INTO admin_otp
(
    otp_code,
    expires_at
)
VALUES
(
    '$otp',
    '$expiresAt'
)
");

$mail = new PHPMailer(true);

$mail->isSMTP();

$mail->Host = SMTP_HOST;

$mail->SMTPAuth = true;

$mail->Username = SMTP_USERNAME;

$mail->Password = SMTP_PASSWORD;

$mail->SMTPSecure = 'tls';

$mail->Port = SMTP_PORT;

$mail->setFrom(
    SMTP_USERNAME,
    'Meeting Room System'
);

$mail->addAddress(ADMIN_EMAIL);

$mail->Subject = 'Admin OTP';

$mail->Body =
"OTP: $otp

หมดอายุภายใน 5 นาที";

try {

    $mail->send();

    echo "
    <h2>ส่ง OTP สำเร็จ</h2>

    <a href='verify.php'>
        กรอกรหัส
    </a>
    ";

} catch (Exception $e) {

    echo $mail->ErrorInfo;

}