<?php
$amount = $_GET['amount'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Deposit Success</title>
<style>
body { font-family: Arial; background:#f0f8ff; padding:40px; }
.box {
    background:white; max-width:400px; margin:auto;
    padding:28px; border-radius:12px;
    text-align:center; box-shadow:0 3px 12px rgba(0,0,0,0.15);
}
.ok { font-size:34px; color:#22c55e; }
a {
    text-decoration:none; background:#2563eb; color:white;
    padding:12px 18px; border-radius:10px; display:inline-block;
    margin-top:20px; font-weight:bold;
}
</style>
</head>
<body>

<div class="box">
    <div class="ok">✔</div>
    <h2>Deposit Successful!</h2>
    <p>Amount Added: <b>Rp <?= number_format($amount) ?></b></p>
    <a href="patient_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
