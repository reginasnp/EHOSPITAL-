<?php
session_start();
require 'connection.php';

// --- Cek pasien login ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

// --- Cek parameter ID ---
if (!isset($_GET['id'])) {
    die("Appointment ID not found.");
}

$appt_id = $_GET['id'];

// --- Ambil appointment dari database ---
$sql = "SELECT * FROM appointments WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
$stmt->bind_param("i", $appt_id);
$stmt->execute();
$result = $stmt->get_result();
$appt = $result->fetch_assoc();
$stmt->close();

if (!$appt) {
    die("Appointment not found.");
}

// --- Pastikan appointment milik pasien ---
if ($appt['user_id'] != $_SESSION['user_id']) {
    die("You cannot reschedule this appointment.");
}

// --- Format date untuk input datetime-local ---
$appt_datetime = date('Y-m-d\TH:i', strtotime($appt['appointment_datetime']));

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reschedule Appointment</title>
<style>
/* Modal overlay */
.modal {
    display: flex; 
    justify-content: center;
    align-items: center;
    position: fixed;
    z-index: 1000; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    background-color: rgba(0,0,0,0.4); 
}

/* Modal content */
.modal-content {
    background-color: #fff;
    padding: 2rem;
    border-radius: 8px;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    text-align: center;
    position: relative;
}

/* Close button */
.close {
    position: absolute;
    top: 0.5rem;
    right: 0.75rem;
    font-size: 24px;
    font-weight: bold;
    color: #aaa;
    cursor: pointer;
}
.close:hover {
    color: #000;
}

input[type=datetime-local] {
    width: 100%;
    padding: 0.5rem;
    margin: 1rem 0;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
}

button {
    padding: 0.6rem 1.2rem;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
}

button:hover {
    background: #1e40af;
}
</style>
</head>
<body>

<!-- Modal -->
<div id="rescheduleModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <form action="update_reschedule.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($appt['id']); ?>">
            <h2>Reschedule Appointment</h2>
            <p><?= htmlspecialchars($appt['doctor_name']) ?> (<?= htmlspecialchars($appt['specialty']) ?>) at <?= date('M j, Y g:i A', strtotime($appt['appointment_datetime'])) ?></p>
            <label>New Date & Time:</label>
            <input type="datetime-local" name="new_datetime" value="<?= $appt_datetime ?>" required>
            <br>
            <button type="submit">Update</button>
        </form>
    </div>
</div>

<script>
// Get modal and close button
const modal = document.getElementById("rescheduleModal");
const closeBtn = modal.querySelector(".close");

// Close modal on clicking X
closeBtn.onclick = () => {
    modal.style.display = "none";
};

// Close modal on clicking outside
window.onclick = (event) => {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};
</script>

</body>
</html>
