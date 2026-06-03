<?php

require 'auth.php';
require 'db.php';

if (!isset($_GET['id'])) {

    header("Location: admin.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "DELETE FROM bookings WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: admin.php");
exit;