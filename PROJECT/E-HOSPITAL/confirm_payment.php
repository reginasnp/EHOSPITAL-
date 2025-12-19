<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// pastikan POST tersedia
$amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
$method = isset($_POST['method']) ? $_POST['method'] : '';

if ($amount <= 0 || empty($method)) {
    die("Invalid payment data.");
}

// UPDATE balance
$sql = "UPDATE patients SET balance = balance + ? WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $amount, $user_id);
$stmt->execute();

// SIMPAN riwayat deposit
$ins = $conn->prepare("INSERT INTO deposit_history (user_id, amount, method) VALUES (?, ?, ?)");
$ins->bind_param("iis", $user_id, $amount, $method);
$ins->execute();

// redirect
header("Location: deposit_success.php?amount=$amount");
exit;
?>
