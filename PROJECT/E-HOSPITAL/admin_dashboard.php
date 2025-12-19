<?php
session_start();

// Cek role admin
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: staff_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f4f8ff;
    }

    /* SIDEBAR */
    .sidebar {
        width: 240px;
        height: 100vh;
        background: #1b3c73;
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 30px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 40px;
        font-size: 22px;
        font-weight: bold;
    }

    .sidebar a {
        display: block;
        padding: 14px 25px;
        color: white;
        text-decoration: none;
        font-size: 16px;
    }

    .sidebar a:hover {
        background: #16325c;
    }

    /* CONTENT */
    .content {
        margin-left: 260px;
        padding: 30px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .logout-btn {
        margin-top: 40px;
        display: block;
        padding: 14px 25px;
        background: #e63946;
        color: white !important;
        text-align: center;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .logout-btn:hover {
        background: #c72d39;
    }

</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>ADMIN PANEL</h2>

    <a href="admin-dashboard.php">Dashboard</a>
    <a href="#">Manage Doctors</a>
    <a href="#">Manage Patients</a>
    <a href="#">Manage Appointments</a>
    <a href="#">Reports</a>

    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <h1>Welcome, Admin!</h1>

    <div class="card">
        <h2>Overview</h2>
        <p>Here you can manage doctors, patients, schedules, and system data.</p>
    </div>

    <div class="card">
        <h2>Quick Actions</h2>
        <ul>
            <li>Add new doctor</li>
            <li>View patient list</li>
            <li>Review upcoming appointments</li>
            <li>Generate system reports</li>
        </ul>
    </div>

</div>

</body>
</html>
