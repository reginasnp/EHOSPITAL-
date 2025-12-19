<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Deposit Balance</title>

<style>
body {
    font-family: Arial, sans-serif;
    background:#f2f6fc;
    padding:20px;
}

.container {
    background:white;
    padding:25px;
    max-width:450px;
    margin:auto;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align:center;
    margin-bottom:25px;
    color:#1d4ed8;
}

input[type="number"] {
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:16px;
}

.payment-list {
    margin-top:20px;
}

.payment-title {
    font-weight:bold;
    margin:15px 0 8px;
    font-size:15px;
    color:#333;
}

.cards {
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}

.card {
    width:100px;
    padding:12px;
    border-radius:10px;
    border:2px solid #e5e7eb;
    cursor:pointer;
    text-align:center;
    font-size:14px;
    background:white;
    transition:0.25s;
}

.card:hover {
    border-color:#2563eb;
}

.card.selected {
    border-color:#2563eb;
    background:#eff6ff;
}

.card img {
    width:45px;
    display:block;
    margin:auto;
    margin-bottom:8px;
}

button {
    width:100%;
    background:#2563eb;
    border:none;
    border-radius:10px;
    padding:14px;
    color:white;
    margin-top:25px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

button:hover {
    background:#1945c9;
}

.hidden-input {
    display:none;
}
</style>

<script>
function selectMethod(method) {
    document.getElementById('payment_method').value = method;

    const cards = document.querySelectorAll('.card');
    cards.forEach(c => c.classList.remove('selected'));

    document.getElementById(method).classList.add('selected');
}
</script>

</head>
<body>

<div class="container">

    <h2>Deposit Balance</h2>

    <form action="process_deposit.php" method="POST">

        <label>Amount</label>
        <input type="number" name="amount" min="10000" placeholder="Minimum 10.000" required>

        <!-- Hidden field for selected method -->
        <input type="hidden" id="payment_method" name="method" class="hidden-input" required>

        <div class="payment-list">
            <div class="payment-title">Virtual Account</div>
            <div class="cards">
                <div class="card" id="VA_BCA" onclick="selectMethod('VA_BCA')">
                    <img src="img/bca.png">
                    BCA VA
                </div>
                <div class="card" id="VA_BRI" onclick="selectMethod('VA_BRI')">
                    <img src="img/brii.png">
                    BRI VA
                </div>
                <div class="card" id="VA_MANDIRI" onclick="selectMethod('VA_MANDIRI')">
                    <img src="img/mandiri.png">

                    Mandiri VA
                </div>
            </div>

            <div class="payment-title">E-Wallet</div>
            <div class="cards">
                <div class="card" id="OVO" onclick="selectMethod('OVO')">
                    <img src="img/ovo.png">
                    OVO
                </div>
                <div class="card" id="DANA" onclick="selectMethod('DANA')">
                    <img src="img/dana.png">
                    DANA
                </div>
                <div class="card" id="GOPAY" onclick="selectMethod('GOPAY')">
                    <img src="img/gopayy.png">
                    GoPay
                </div>
                <div class="card" id="SHOPEEPAY" onclick="selectMethod('SHOPEEPAY')">
                    <img src="img/shopeepay.png">
                    ShopeePay
                </div>
            </div>

            <div class="payment-title">QRIS</div>
            <div class="cards">
                <div class="card" id="QRIS" onclick="selectMethod('QRIS')">
                    <img src="img/qris.png">
                    QRIS
                </div>
            </div>
        </div>

        <button type="submit">Continue</button>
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
