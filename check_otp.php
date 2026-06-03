<?php

session_start();

require 'db.php';

$otp = trim($_POST['otp']);

$result = $conn->query("
SELECT *
FROM admin_otp
WHERE otp_code = '$otp'
AND expires_at > NOW()
");

if ($result->num_rows > 0) {

    session_regenerate_id(true);

    $_SESSION['admin'] = true;

    $_SESSION['login_time'] = time();

    $conn->query("DELETE FROM admin_otp");

    header("Location: admin.php");
    exit;
}

echo "OTP ไม่ถูกต้อง";