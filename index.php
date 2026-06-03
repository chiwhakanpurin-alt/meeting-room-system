<?php

require 'db.php';

$bookings = $conn->query("
    SELECT *
    FROM bookings
    ORDER BY booking_date ASC, start_time ASC
");

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องประชุม</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

<div class="container">

    <h1>ระบบจองห้องประชุม</h1>
    <p>เลือกห้องประชุมที่ต้องการจอง</p>

    <div class="rooms">

        <div class="card">
            <h2>ห้อง ปลายน้ำ</h2>
            <p>รองรับ 30 คน</p>
            <a href="book.php?room=A">
                <button>จองห้อง</button>
            </a>
        </div>

        <div class="card">
            <h2>ห้อง อ้ายเขียว</h2>
            <p>รองรับ 12 คน</p>
            <a href="book.php?room=B">
                <button>จองห้อง</button>
            </a>
        </div>

        <div class="card">
            <h2>ห้อง พรหมโลก</h2>
            <p>รองรับ 25 คน</p>
            <a href="book.php?room=C">
                <button>จองห้อง</button>
            </a>
        </div>

    </div>

    <a href="send_otp.php">
    <button class="admin-btn">
        Admin
    </button>
</a>
<button class="sidebar-toggle" onclick="openSidebar()">
    ◀
</button>

<div id="overlay" class="overlay" onclick="closeSidebar()"></div>

<div id="bookingSidebar" class="booking-sidebar">

    <div class="sidebar-header">

        <h2>รายการจอง</h2>

        <button onclick="closeSidebar()">
            ✕
        </button>

    </div>

    <?php while($row = $bookings->fetch_assoc()) : ?>

<div class="booking-item">

    <strong>
        ห้อง <?= htmlspecialchars($row['room_name']) ?>
    </strong>

    <p>
        <?= htmlspecialchars($row['booking_date']) ?>
    </p>

    <p>
        <?= htmlspecialchars($row['start_time']) ?>
        -
        <?= htmlspecialchars($row['end_time']) ?>
    </p>

    <p>
        <?= htmlspecialchars($row['user_name']) ?>
    </p>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>
<script>

function openSidebar(){

    document
        .getElementById('bookingSidebar')
        .style.right = '0';

    document
        .getElementById('overlay')
        .classList.add('active');
}

function closeSidebar(){

    document
        .getElementById('bookingSidebar')
        .style.right = '-380px';

    document
        .getElementById('overlay')
        .classList.remove('active');
}

</script>