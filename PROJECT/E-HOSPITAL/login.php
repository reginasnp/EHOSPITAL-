<?php
session_start();

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ehospital_db';
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$error = '';

// LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = 'patient';

    $stmt = $conn->prepare("SELECT id, password_hash, name FROM users WHERE email = ? AND role = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $user = $result->fetch_assoc()) {

        // 🔥 HASH password input dengan SHA256
        $input_hash = hash('sha256', $password);

        // 🔥 Cocokkan manual, jangan pakai password_verify()
        if ($input_hash === $user['password_hash']) {

            // Login sukses
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $role;

            header("Location: patient_dashboard.php");
            exit;

        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Login | eHospital</title>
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
            <a href="register.php" class="btn-login">Sign Up</a>
        </nav>
    </div>
</header>

<main>
    <div class="container2 login-container">
        <section class="login-panel active">
            <div class="icon-circle">
                <svg viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="7" r="5"></circle>
                    <path d="M12 14c-6 0-9 3-9 7h18c0-4-3-7-9-7z"></path>
                </svg>
            </div>
            <h2 class="welcome-text">Welcome Back</h2>
            <p class="welcome-desc">Sign in to book appointments and view your health records.</p>

            <?php if ($error): ?>
                <p class="error-msg"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <label>Email</label>
                <input type="email" name="email" placeholder="your.email@example.com" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
                <button type="submit" name="login" class="sign-in">Sign In</button>
            </form>

            <p class="register">Don't have an account? <a href="register.php">Register now</a></p>
            <p class="staff-link"><a href="staff_login.php">Staff & Admin Portal </a></p>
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
      <a href="register.php">Register</a>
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
