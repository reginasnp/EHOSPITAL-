<?php
session_start();
require 'connection.php';

// --- Cek pasien login ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

// --- Validasi POST ---
if (!isset($_POST['id']) || !isset($_POST['new_datetime'])) {
    die("Incomplete form submission.");
}

$appt_id = $_POST['id'];
$new_datetime = $_POST['new_datetime'];

// --- Ambil appointment dari database ---
$sql = "SELECT * FROM appointments WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
$stmt->bind_param("i", $appt_id);
$stmt->execute();
$result = $stmt->get_result();
$appt = $result->fetch_assoc();
$stmt->close();

if (!$appt) {
    die("Appointment not found.");
}

// --- Pastikan appointment milik pasien ---
if ($appt['user_id'] != $_SESSION['user_id']) { // ganti sesuai field di DB
    die("You cannot reschedule this appointment.");
}

// --- Update appointment datetime ---
$update_sql = "UPDATE appointments SET appointment_datetime = ? WHERE id = ?";
$stmt = $conn->prepare($update_sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
$stmt->bind_param("si", $new_datetime, $appt_id);
$success = $stmt->execute();
$stmt->close();
$conn->close();

// --- Redirect ke dashboard dengan pesan ---
if ($success) {
    header("Location: patient_dashboard.php?message=Appointment+rescheduled+successfully");
    exit;
} else {
    die("Failed to update appointment.");
}
?>
