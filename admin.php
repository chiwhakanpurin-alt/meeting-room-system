<?php

require 'auth.php';

require 'db.php';

$result = $conn->query("
SELECT *
FROM bookings
ORDER BY booking_date DESC
");

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="CSS/admin.css">
</head>
<body>

<h1>รายการจองห้องประชุม</h1>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>ห้อง</th>
    <th>ผู้จอง</th>
    <th>วันที่</th>
    <th>เริ่ม</th>
    <th>สิ้นสุด</th>
    <th>จัดการ</th>
</tr>

<?php while($row = $result->fetch_assoc()) : ?>

<tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['room_name']) ?></td>
<td><?= htmlspecialchars($row['user_name'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($row['booking_date'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($row['start_time'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($row['end_time'], ENT_QUOTES, 'UTF-8') ?></td>
<td>

    <a
    href="delete_booking.php?id=<?= $row['id'] ?>"
    onclick="return confirm('คุณต้องการลบรายการนี้ใช่หรือไม่?')"
>
    ลบ
</a>

</td>

<hr>
</tr>

<?php endwhile; ?>

</table>

</body>
</html>
<link rel="stylesheet" href="CSS/admin.css">