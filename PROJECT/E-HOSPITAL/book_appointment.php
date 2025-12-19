<?php
session_start();
require_once 'connection.php';
require 'check_balance.php';
require 'update_balance_after_booking.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_name = trim($_POST['doctor_name']);
    $specialty = trim($_POST['specialty']);
    $appointment_datetime = $_POST['appointment_datetime'];

    if (empty($doctor_name) || empty($specialty) || empty($appointment_datetime)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor_name, specialty, appointment_datetime, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("isss", $user_id, $doctor_name, $specialty, $appointment_datetime);
        $executed = $stmt->execute();
        if ($executed) {
            $success = "Appointment has been booked successfully!";
        } else {
            $error = "Failed to book appointment. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Book Appointment | eHospital</title>
<style>
  body { font-family: Arial, sans-serif; background: #f9fafb; padding: 2rem; }
  form { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 6px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
  label { display: block; margin: 0.8rem 0 0.3rem; font-weight: bold; }
  input[type=text], input[type=datetime-local] { width: 100%; padding: 0.5rem; border-radius: 4px; border: 1px solid #ccc; }
  /* Tombol desain baru */
  button { 
    margin-top: 1rem; 
    background: #0051ff;    /* Warna biru cerah */
    color: white;           /* Teks putih */
    padding: 0.75rem 1.5rem; 
    border: none; 
    border-radius: 8px;     
    cursor: pointer; 
    font-weight: 700; 
    font-size: 1rem; 
    transition: background-color 0.3s ease; 
  }
  button:hover { 
    background: #003bb5;    /* Warna lebih gelap saat hover */
  }
  .message { margin: 1rem 0; padding: 0.75rem; border-radius: 4px; }
  .error { background: #fda4af; color: #7f1d1d; }
  .success { background: #bbf7d0; color: #14532d; }
  a.back-link { display: block; text-align: center; margin-top: 1.5rem; color: #2563eb; text-decoration: none; }
  a.back-link:hover { text-decoration: underline; }
</style>
</head>
<body>

<h2 style="text-align:center;">Book New Appointment</h2>

<?php if ($error): ?>
  <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php elseif ($success): ?>
  <div class="message success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form action="book_appointment.php" method="POST" novalidate>
  <label for="doctor_name">Doctor Name</label>
  <input type="text" id="doctor_name" name="doctor_name" required placeholder="Enter doctor's full name"
    value="<?= isset($_POST['doctor_name']) ? htmlspecialchars($_POST['doctor_name']) : '' ?>">

  <label for="specialty">Specialty</label>
  <input type="text" id="specialty" name="specialty" required placeholder="e.g. Cardiology, Dermatology"
    value="<?= isset($_POST['specialty']) ? htmlspecialchars($_POST['specialty']) : '' ?>">

  <label for="appointment_datetime">Appointment Date & Time</label>
  <input type="datetime-local" id="appointment_datetime" name="appointment_datetime" required
    value="<?= isset($_POST['appointment_datetime']) ? htmlspecialchars($_POST['appointment_datetime']) : '' ?>">

  <button type="submit">Book Appointment</button>
</form>

<a href="patient_dashboard.php" class="back-link"> Back to Dashboard</a>

</body>
</html>
