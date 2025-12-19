<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM visits WHERE user_id = ? ORDER BY visit_date DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$visit = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Last Visit</title>
<style>
.box{padding:20px;border:1px solid #ddd;border-radius:8px;width:350px;background:#fafafa;margin-top:20px;}
a.btn{padding:10px 16px;background:#2d70ff;color:white;text-decoration:none;border-radius:6px;}
</style>
</head>
<body>

<h2>Your Last Visit</h2>
<a class="btn" href="patient_dashboard.php">← Back</a>

<?php if ($visit): ?>
<div class="box">
<p><b>Date:</b> <?= $visit['visit_date'] ?></p>
<p><b>Doctor:</b> <?= $visit['doctor'] ?></p>
<p><b>Notes:</b> <?= $visit['notes'] ?></p>
</div>
<?php else: ?>
<p>No visit history found.</p>
<?php endif; ?>

</body>
</html>