<?php

$room = $_GET['room'] ?? '';

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>จองห้อง</title>

    <link rel="stylesheet" href="CSS/book.css">

</head>
<body>

<div class="booking-card">

    <h1>จองห้อง <?php echo $room; ?></h1>

    <form action="save_booking.php" method="POST">

        <input
            type="hidden"
            name="room_name"
            value="<?php echo $room; ?>"
        >

        <input
            type="text"
            name="user_name"
            placeholder="ชื่อผู้จอง"
            required
        >

        <input
            type="date"
            name="booking_date"
            required
        >

        <input
            type="time"
            name="start_time"
            required
        >

        <input
            type="time"
            name="end_time"
            required
        >

        <button type="submit">
            จองห้อง
        </button>

    </form>

</div>

</body>
</html>
<link rel="stylesheet" href="CSS/book.css">