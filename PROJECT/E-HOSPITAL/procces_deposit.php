<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$amount = $_POST['amount'];
$method = $_POST['method'];

if ($amount < 10000) {
    die("Minimum deposit is 10.000");
}

// Generate code pembayaran dummy
$payment_code = strtoupper($method) . rand(10000000, 99999999);

// Simpan ke database
$stmt = $conn->prepare("INSERT INTO deposit_history (user_id, amount, method, payment_code, status)
                        VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param("iiss", $user_id, $amount, $method, $payment_code);
$stmt->execute();

$deposit_id = $conn->insert_id;

header("Location: payment_instruction.php?id=$deposit_id");
exit;
