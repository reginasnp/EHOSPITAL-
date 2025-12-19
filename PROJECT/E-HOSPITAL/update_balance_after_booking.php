<?php
require 'connection.php';

$user_id = $_SESSION['user_id'];
$cost = 50000;

// potong saldo
$sql = "UPDATE users SET balance = balance - ? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $cost, $user_id);
$stmt->execute();