<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// FIX QUERY — pakai appointment_datetime
$sql = "SELECT * FROM appointments 
        WHERE user_id = ? 
        ORDER BY appointment_datetime ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Appointments</title>
<style>
table {width:100%;border-collapse:collapse;margin-top:20px;}
th,td {padding:12px;border-bottom:1px solid #ddd;text-align:left;}
th {background:#f5f5f5;}
a.btn{padding:10px 16px;background:#2d70ff;color:white;text-decoration:none;border-radius:6px;}
</style>
</head>
<body>

<h2>Your Appointments</h2>
<a class="btn" href="patient_dashboard.php"> Back to Dashboard</a>

<table>
<tr>
    <th>Date</th>
    <th>Doctor</th>
    <th>Specialty</th>
    <th>Status</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= date('M j, Y g:i A', strtotime($row['appointment_datetime'])) ?></td>
    <td><?= $row['doctor_name'] ?></td>
    <td><?= $row['specialty'] ?></td>
    <td><?= ucfirst($row['status']) ?></td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>
