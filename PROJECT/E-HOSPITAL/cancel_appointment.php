<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Update appointment status
$sql = "UPDATE appointments 
        SET status='cancelled' 
        WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

// Refund deposit 50k
$refund = 50000;
$refSql = "UPDATE users SET balance = balance + ? WHERE id = ?";
$stmt2 = $conn->prepare($refSql);
$stmt2->bind_param("ii", $refund, $user_id);
$stmt2->execute();

header("Location: patient_dashboard.php?success=cancelled");
exit;
