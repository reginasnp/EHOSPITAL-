<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Helper function for query error debugging
function safeQuery($conn, $sql) {
    $q = $conn->query($sql);
    if (!$q) {
        die("<b>SQL ERROR:</b> " . $conn->error . "<br><b>QUERY:</b> " . $sql);
    }
    return $q;
}
?>
<!DOCTYPE html>
<html>
<head>
<title> HISTORY </title>
<style>
section {margin-bottom:40px;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{padding:10px;border-bottom:1px solid #ccc;}
th{background:#f0f0f0;}
a.btn{padding:10px 16px;background:#2d70ff;color:white;text-decoration:none;border-radius:6px;}
h2{margin-bottom:10px;}
</style>
</head>
<body>


<!-- APPOINTMENTS SECTION -->
<section>
<h3>Appointments</h3>
<table>
<tr><th>Date</th><th>Doctor</th><th>Status</th></tr>
<?php
$q = $conn->query("SELECT * FROM appointments WHERE user_id=$user_id ORDER BY appointment_datetime DESC");
while($a = $q->fetch_assoc()):
?>
<tr>
<td><?= $a['appointment_datetime'] ?></td>
<td><?= $a['doctor_name'] ?></td>
<td><?= $a['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- PRESCRIPTIONS SECTION -->
<section>
<h3>Prescriptions</h3>
<table>
<tr><th>Medication</th><th>Dosage</th><th>Status</th></tr>
<?php
$q = safeQuery($conn, "SELECT * FROM prescriptions WHERE user_id=$user_id ORDER BY id DESC");
while($p = $q->fetch_assoc()):
?>
<tr>
<td><?= $p['medication'] ?></td>
<td><?= $p['dosage'] ?></td>
<td><?= $p['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- ACTIVE PRESCRIPTIONS SECTION -->
<section>
<h3>Active Prescriptions</h3>
<table>
<tr><th>Medication</th><th>Dosage</th><th>Status</th></tr>
<?php
$q = safeQuery($conn, "SELECT * FROM active_prescriptions WHERE user_id=$user_id ORDER BY id DESC");
while($ap = $q->fetch_assoc()):
?>
<tr>
<td><?= $ap['medication_name'] ?></td>
<td><?= $ap['dosage'] ?></td>
<td><?= $ap['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- MEDICAL RECORDS SECTION -->
<section>
<h3>Medical Records</h3>
<table>
<tr><th>Title</th><th>Date</th><th>Provider</th></tr>
<?php
$q = safeQuery($conn, "SELECT * FROM medical_records WHERE user_id=$user_id ORDER BY record_date DESC");
while($m = $q->fetch_assoc()):
?>
<tr>
<td><?= $m['title'] ?></td>
<td><?= $m['record_date'] ?></td>
<td><?= $m['provider'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- REFILL REQUESTS SECTION -->
<section>
<h3>Refill Requests</h3>
<table>
<tr><th>Requested At</th><th>Prescription ID</th><th>Status</th><th>Notes</th></tr>
<?php
$q = $conn->query("SELECT * FROM refill_requests WHERE user_id=$user_id ORDER BY requested_at DESC");
while($r = $q->fetch_assoc()):
?>
<tr>
<td><?= $r['requested_at'] ?></td>
<td><?= $r['prescription_id'] ?></td>
<td><?= $r['status'] ?></td>
<td><?= $r['notes'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</section>

</body>
                                           <a class="btn" href="patient_dashboard.php"> Back</a>
</html>
