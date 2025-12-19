<?php
session_start();
require 'connection.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil resep aktif
$query = $conn->prepare("
    SELECT id, medication_name, dosage 
    FROM active_prescriptions
    WHERE user_id = ? AND status = 'active'
");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$has_prescriptions = $result->num_rows > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Refill Prescription</title>
<link rel="stylesheet" href="popup.css">

<style>
body {
    background: #f5f7fb;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}
.container {
    width: 90%;
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}
h2 {
    margin-bottom: 20px;
    color: #333;
}
label {
    font-weight: 600;
    margin-top: 15px;
    display: block;
    color: #444;
}
select, textarea, button {
    width: 100%;
    padding: 12px;
    border: 1px solid #d0d0d0;
    border-radius: 8px;
    margin-top: 6px;
    font-size: 15px;
    background: #fafafa;
}
select:disabled {
    background: #eee;
}
button {
    background: #1976d2;
    color: white;
    border: none;
    margin-top: 20px;
    cursor: pointer;
    font-weight: 600;
    border-radius: 8px;
}
button:hover {
    background: #0d5db3;
}
.note {
    font-size: 13px;
    margin-top: 12px;
    color: #666;
}
.empty-warning {
    margin-top: 12px;
    background: #ffe4e4;
    padding: 12px;
    border-left: 4px solid #d9534f;
    border-radius: 6px;
    color: #a94442;
}
.back {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    font-weight: 600;
    color: #1976d2;
}
</style>
</head>
<body>

<div class="container">

    <h2>Request Prescription Refill</h2>

    <form action="refill_prescription_action.php" method="POST">

        <!-- DROPWODWN MEDICATION -->
        <label>Select Medication</label>
        <select name="prescription_id" <?= $has_prescriptions ? "" : "disabled" ?> required>
            <option value="" disabled selected>— Choose Medication —</option>

            <?php if ($has_prescriptions): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['medication_name'] ?> (<?= $row['dosage'] ?>)
                    </option>
                <?php endwhile; ?>
            <?php else: ?>
                <option value="" disabled>No active prescriptions available</option>
            <?php endif; ?>
        </select>

        <?php if (!$has_prescriptions): ?>
            <div class="empty-warning">
                You currently have no active prescriptions available for refill.
            </div>
        <?php endif; ?>

        <!-- PHARMACY LOCATION -->
        <label>Pharmacy Location</label>
        <select name="pharmacy_location" required>
            <option value="" disabled selected>— Choose Pharmacy —</option>
            <option value="Main Hospital Pharmacy">Main Hospital Pharmacy</option>
            <option value="GVS Pharmacy Downtown">GVS Pharmacy Downtown</option>
            <option value="24H City Clinic Pharmacy">24H City Clinic Pharmacy</option>
        </select>

        <!-- NOTES -->
        <label>Additional Notes (optional)</label>
        <textarea name="notes" placeholder="Write additional notes if needed..."></textarea>

        <!-- SUBMIT BUTTON -->
        <button type="submit" <?= $has_prescriptions ? "" : "disabled" ?>>
            Submit Refill Request
        </button>

        <p class="note">Refill requests are typically processed within 24-48 hours.</p>

    </form>

    <a class="back" href="patient_dashboard.php"> Back to Dashboard</a>

</div>

</body>
</html>
