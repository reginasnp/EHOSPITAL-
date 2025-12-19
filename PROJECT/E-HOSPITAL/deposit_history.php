<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM deposit_history WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Deposit History</title>

<style>
body { font-family: Arial; background:#eef2ff; padding:30px; }
table { width: 100%; background:white; border-collapse: collapse; border-radius:10px; overflow:hidden; }
th, td { padding:14px; border-bottom:1px solid #ddd; }
th { background:#dbeafe; }
</style>

</head>
<body>

<h2>Your Deposit History</h2>

<table>
<tr>
    <th>Amount</th>
    <th>Method</th>
    <th>Date</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td>Rp <?= number_format($row['amount']) ?></td>
    <td><?= $row['method'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
