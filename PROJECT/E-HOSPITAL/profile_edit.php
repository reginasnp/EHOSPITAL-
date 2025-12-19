<?php
session_start();
require_once 'connection.php';

// Pastikan role patient
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$error = '';
$success = '';

// Ambil data pasien dari database
$stmt = $conn->prepare("SELECT name, phone, email FROM patients WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Validasi sederhana
    if (empty($name) || empty($phone) || empty($email)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("UPDATE patients SET name = ?, phone = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $phone, $email, $user_id);
        if ($stmt->execute()) {
            $success = "Profile updated successfully.";
            // Refresh data dari database
            $user['name'] = $name;
            $user['phone'] = $phone;
            $user['email'] = $email;
        } else {
            $error = "Update failed. Please try again.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8" />
<title>Edit Profile | eHospital</title>
<style>
  body { font-family: Arial, sans-serif; background: #f9fafb; padding: 2rem; max-width: 400px; margin: auto;}
  form { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 6px rgba(0,0,0,0.1); }
  label { display: block; margin-top: 1rem; font-weight: bold; }
  input { width: 100%; padding: 0.5rem; margin-top: 0.3rem; border-radius: 4px; border: 1px solid #ccc; }
  button { margin-top: 1.5rem; background: #2563eb; color: white; border: none; padding: 0.7rem; border-radius: 6px; font-weight: bold; cursor: pointer;}
  button:hover { background: #1e40af; }
  .message { margin: 1rem 0; padding: 0.7rem; border-radius: 4px; }
  .error { background: #fca5a5; color: #7f1d1d; }
  .success { background: #bbf7d0; color: #14532d; }
  a { display: inline-block; margin-top: 1rem; color: #2563eb; text-decoration: none; }
  a:hover { text-decoration: underline; }
</style>
</head>
<body>

<h2>Edit Profile</h2>

<?php if ($error): ?>
  <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="message success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="POST" action="profile_edit.php">
  <label for="name">Full Name</label>
  <input type="text" id="name" name="name" required value="<?= htmlspecialchars($user['name']) ?>" />

  <label for="phone">Phone</label>
  <input type="text" id="phone" name="phone" required value="<?= htmlspecialchars($user['phone']) ?>" />

  <label for="email">Email</label>
  <input type="email" id="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>" />

  <button type="submit">Save Changes</button>
</form>

<a href="patient_dashboard.php"> Back to Dashboard</a>

</body>
</html>
