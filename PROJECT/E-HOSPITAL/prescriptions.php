<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM prescriptions WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Prescriptions</title>
<style>
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:12px;border-bottom:1px solid #ddd;}
th{background:#f5f5f5;}
a.btn{padding:10px 16px;background:#2d70ff;color:white;text-decoration:none;border-radius:6px;}
</style>
</head>
<body>

<h2>Your Prescriptions</h2>
<a class="btn" href="patient_dashboard.php"> Back</a>

<table>
<tr>
    <th>Medication</th>
    <th>Dosage</th>
    <th>Doctor</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['medication'] ?></td>
    <td><?= $row['dosage'] ?></td>
    <td><?= $row['doctor'] ?></td>
    <td><?= ucfirst($row['status']) ?></td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>
