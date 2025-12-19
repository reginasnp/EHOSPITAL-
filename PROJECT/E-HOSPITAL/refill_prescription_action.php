<?php
session_start();
require 'connection.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Pastikan request itu POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: refill_prescription.php");
    exit();
}

// Ambil data form
$prescription_id = $_POST['prescription_id'];
$pharmacy_location = $_POST['pharmacy_location'];
$notes = isset($_POST['notes']) ? trim($_POST['notes']) : "";

// 1. Validasi apakah prescription_id benar-benar milik user
$check = $conn->prepare("
    SELECT id FROM active_prescriptions 
    WHERE id = ? AND user_id = ? AND status = 'active'
");
$check->bind_param("ii", $prescription_id, $user_id);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows === 0) {
    // Prescription tidak cocok → hindari penyalahgunaan
    $_SESSION['error'] = "Invalid prescription selected.";
    header("Location: refill_prescription.php");
    exit();
}

// 2. Insert refill request
$insert = $conn->prepare("
    INSERT INTO refill_request (user_id, prescription_id, pharmacy_location, notes, request_date, status)
    VALUES (?, ?, ?, ?, NOW(), 'pending')
");
$insert->bind_param("iiss", $user_id, $prescription_id, $pharmacy_location, $notes);

if ($insert->execute()) {
    $_SESSION['success'] = "Your refill request has been submitted.";
} else {
    $_SESSION['error'] = "Failed to submit request. Please try again.";
}

// 3. Redirect balik ke halaman refill
header("Location: refill_prescription.php");
exit();
?>
