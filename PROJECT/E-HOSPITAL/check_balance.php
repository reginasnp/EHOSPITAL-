<?php
require 'connection.php';

$user_id = $_SESSION['user_id'];

$q = $conn->query("SELECT balance FROM users WHERE id=$user_id");
$row = $q->fetch_assoc();

if ($row['balance'] < 50000) {
    header("Location: deposit.php?error=notenough");
    exit;
}