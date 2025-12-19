<?php
session_start();
require 'connection.php';

if (!isset($_POST['amount']) || !isset($_POST['method'])) {
    header("Location: deposit.php");
    exit;
}

$amount = $_POST['amount'];
$method = $_POST['method'];

$paymentCodes = [
    "VA_BCA" => "12345678901",
    "VA_BRI" => "77788999001",
    "VA_MANDIRI" => "900123456789",
    "OVO" => "081234567890",
    "DANA" => "081234567891",
    "GOPAY" => "081234567892",
    "SHOPEEPAY" => "081234567893",
    "QRIS" => "SCAN-QR-123456"
];

$code = $paymentCodes[$method] ?? "UNKNOWN";
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Instructions</title>

<style>
body { font-family: Arial; background:#f2f6fc; padding:30px; }
.box { background:white; padding:25px; max-width:500px; margin:auto;
      border-radius:12px; box-shadow:0 4px 14px rgba(0,0,0,0.1); }
.code-box { background:#eef2f7; padding:14px; border-radius:8px; text-align:center;
            font-weight:bold; margin-top:10px; }
.button { display:block; padding:14px; background:#2563eb; color:white;
          border-radius:10px; margin-top:20px; text-align:center; }
.loading-overlay { display:none; position:fixed; inset:0;
                   background:rgba(0,0,0,0.4); justify-content:center; align-items:center; }
.loader { width:45px; height:45px; border:5px solid #fff;
          border-top-color:transparent; border-radius:50%;
          animation: spin 1s linear infinite; }
@keyframes spin{ to{ transform:rotate(360deg);} }
</style>

</head>
<body>

<div class="box">
    <h2>Complete Your Payment</h2>

    <p><b>Amount:</b> Rp <?= number_format($amount) ?></p>
    <p><b>Payment Method:</b> <?= $method ?></p>

    <p>Use this code:</p>
    <div class="code-box"><?= $code ?></div>

    <form action="confirm_payment.php" method="POST">
        <input type="hidden" name="amount" value="<?= $amount ?>">
        <input type="hidden" name="method" value="<?= $method ?>">
        <button class="button">I Have Paid</button>
    </form>
</div>

<div class="loading-overlay" id="loading">
    <div class="loader"></div>
</div>

<script>
document.querySelector("form")?.addEventListener("submit", () => {
    document.getElementById("loading").style.display = "flex";
});
</script>

</body>
</html>
