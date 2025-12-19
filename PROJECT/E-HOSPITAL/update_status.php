<?php
session_start();
include 'connection.php';

// --- Cek pasien login ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

// --- Validasi GET ---
$id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

if (!$id || !$status) {
    die("Invalid request.");
}

// --- Prepared statement untuk update ---
$stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND user_id=?");
$stmt->bind_param("sii", $status, $id, $_SESSION['user_id']); // pastikan pasien hanya bisa update miliknya
$stmt->execute();
$stmt->close();

header("Location: dashboard_patient.php?message=Status+updated");
exit;
?>
