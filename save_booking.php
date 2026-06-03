<?php

require 'db.php';

$room_name = trim($_POST['room_name']);
$user_name = trim($_POST['user_name']);
$booking_date = $_POST['booking_date'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];


// ==========================
// Validation
// ==========================

if (
    empty($room_name) ||
    empty($user_name) ||
    empty($booking_date) ||
    empty($start_time) ||
    empty($end_time)
) {

    die("กรอกข้อมูลไม่ครบ");
}

if ($start_time >= $end_time) {

    die("เวลาเริ่มต้องน้อยกว่าเวลาสิ้นสุด");
}


// ==========================
// เช็กเวลาชน
// ==========================

$stmt = $conn->prepare("
    SELECT id
    FROM bookings
    WHERE room_name = ?
    AND booking_date = ?
    AND (
        start_time < ?
        AND end_time > ?
    )
");

$stmt->bind_param(
    "ssss",
    $room_name,
    $booking_date,
    $end_time,
    $start_time
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    die("
    <!DOCTYPE html>
    <html lang='th'>
    <head>

        <meta charset='UTF-8'>

        <title>จองไม่สำเร็จ</title>

        <link rel='stylesheet' href='CSS/success.css'>

    </head>
    <body>

        <div class='success-card'>

            <h2>❌ ห้องนี้ถูกจองแล้ว</h2>

            <p>
                กรุณาเลือกช่วงเวลาอื่น
            </p>

            <a href='javascript:history.back()'>
                <button>
                    กลับ
                </button>
            </a>

        </div>

    </body>
    </html>
    ");
}


// ==========================
// INSERT
// ==========================

$stmt = $conn->prepare("
    INSERT INTO bookings
    (
        room_name,
        user_name,
        booking_date,
        start_time,
        end_time
    )
    VALUES
    (
        ?, ?, ?, ?, ?
    )
");

$stmt->bind_param(
    "sssss",
    $room_name,
    $user_name,
    $booking_date,
    $start_time,
    $end_time
);

if ($stmt->execute()) {

    echo "
    <!DOCTYPE html>
    <html lang='th'>
    <head>

        <meta charset='UTF-8'>

        <title>จองสำเร็จ</title>

        <link rel='stylesheet' href='CSS/success.css'>

    </head>
    <body>

        <div class='success-card'>

            <h2>🎉 จองห้องสำเร็จ</h2>

            <p>
                บันทึกข้อมูลการจองเรียบร้อยแล้ว
            </p>

            <a href='index.php'>
                <button>
                    กลับหน้าแรก
                </button>
            </a>

        </div>

    </body>
    </html>
    ";

} else {

    echo $stmt->error;
}