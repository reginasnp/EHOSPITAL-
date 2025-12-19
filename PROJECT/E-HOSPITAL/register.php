<?php 
session_start();
require_once "connection.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (!$name || !$email || !$password || !$confirm) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'patient';
        $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("SQL Prepare error: " . $conn->error);
        }
        $stmt->bind_param("ssss", $name, $email, $hash, $role);
        if ($stmt->execute()) {
            $success = "Account created successfully. Please <a href='login.php'>log in</a>.";
        } else {
            $error = "Email already registered.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Registration | eHospital</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="header-inner container">
        <a href="index.html" class="logo" aria-label="eHospital">
            <svg viewBox="0 0 64 64"><path d="M8 32h8l8-16 8 32 8-16 8 16h8" stroke="#2563EB" fill="none" stroke-width="4" stroke-linejoin="round"/></svg>
            eHospital
        </a>
        <nav>
            <a href="index.html">Home</a>
            <a href="services.html">Services</a>
            <a href="about.html">About</a>
            <a href="login.php" class="btn-login">Login</a>
        </nav>
    </div>
</header>

<main>
    <div class="container2 login-container">
        <section class="login-panel active">
            <h2>Create Your Account</h2>

            <?php if ($error): ?>
                <p class="error-msg"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success-msg"><?= $success ?></p>
            <?php endif; ?>

            <form method="POST" class="register-form">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Your Full Name" required>
                <label>Email</label>
                <input type="email" name="email" placeholder="your.email@example.com" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" name="register" class="sign-in">Register</button>
            </form>

            <p class="register">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </div>
</main>

<footer>
  <div class="footer-container container">
    <div class="footer-col">
      <h4>eHospital</h4>
      <p>Providing world-class healthcare services with cutting-edge technology.</p>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <a href="index.html">Home</a><br />
      <a href="services.html">Services</a><br />
      <a href="#about">About Us</a><br />
      <a href="login.php">Login</a>
    </div>
    <div class="footer-col">
      <h4>Services</h4>
      <p>Emergency Care</p>
      <p>General Consultation</p>
      <p>Specialist Services</p>
      <p>Laboratory</p>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <p>Email: info@ehospital.com</p>
      <p>Phone: +1 (555) 123-4567</p>
      <p>Emergency: +1 (555) 911-0000</p>
      <p>Address: 123 Medical Center Dr.</p>
    </div>
  </div>
  <p class="footer-bottom">© 2025 eHospital. All rights reserved.</p>
</footer>

<button id="live-chat-btn" aria-label="Chat with eHospital" title="Chat with us">
  <svg width="24" height="24" fill="white" viewBox="0 0 24 24">
    <path d="M3 3h18v14H7l-4 4V3z"/>
  </svg>
</button>
<script src="js/script.js"></script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6916bbced46f6219570f83ef/1ja0cr8n2';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
</body>
</html>
