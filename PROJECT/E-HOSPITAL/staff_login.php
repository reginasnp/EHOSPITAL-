<?php
session_start();
require_once "connection.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Role validation
    if (!in_array($role, ['doctor', 'admin'])) {
        $error = "Role tidak valid.";
    } else {

        $stmt = $conn->prepare("SELECT id, name, password_hash, role FROM staff_users WHERE email=? AND role=?");

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user = $res->fetch_assoc()) {

            if (password_verify($password, $user['password_hash'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'doctor') {
                    header("Location: doctor_dashboard.php");
                    exit;
                } elseif ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                    exit;
                }

            } else {
                $error = "Invalid password.";
            }

        } else {
            $error = "User not found for selected role.";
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
<title>Staff Login | eHospital</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="css/style.css">

<style>
body { background: #080b13ff; color: white; }
.login-container { background: #111827; box-shadow: none; }
.staff-login-panel {
  background: #161e29ff;
  padding: 40px;
  border-radius: 18px;
  max-width: 420px;
  margin: 60px auto;
  box-shadow: 0 0 40px rgba(0,0,0,0.6);
}
.staff-login-panel h2 { color: #fff; text-align: center; margin-bottom: 20px; }
.role-switch { display: flex; justify-content: center; gap: 10px; margin-bottom: 20px; }
.role-switch button {
  flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer;
  font-weight: 600; color: #fff; background: #2563eb;
  transition: background 0.3s;
}
.role-switch button.active { background: #123368ff; }
.error-msg { color: #f87171; text-align: center; margin-bottom: 10px; }
</style>
</head>
<body>

<header>
  <div class="header-inner container">
    <a href="index.html" class="logo" aria-label="eHospital">
      <svg viewBox="0 0 64 64"><path d="M8 32h8l8-16 8 32 8-16 8 16h8" stroke="#2563EB" fill="none" stroke-width="4" stroke-linejoin="round"/></svg>
      eHospital
    </a>
    <nav>
      <a href="index.html" class="nav-link">Home</a>
      <a href="services.html" class="nav-link">Services</a>
      <a href="about.html" class="nav-link">About</a>
      <a href="login.php" class="btn-login active">Login</a>
    </nav>
  </div>
</header>

<div class="staff-login-panel">
  <h2>Staff & Admin Login</h2>

  <?php if ($error): ?>
      <p class="error-msg"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <div class="role-switch">
    <button id="doctor-btn" class="active">Doctor</button>
    <button id="admin-btn">Admin</button>
  </div>

  <form method="POST" id="loginForm">
    <input type="hidden" name="role" id="roleInput" value="doctor">

    <label>Email</label>
    <input type="email" name="email" placeholder="[staff role]@ehospital.com" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" required>

    <button type="submit" name="login" class="sign-in">Sign In</button>
  </form>

  <p style="text-align:center;margin-top:20px;">
    <a href="login.php" style="color:#93c5fd;"> Back to Patient Login</a>
  </p>
</div>

<script>
const doctorBtn = document.getElementById('doctor-btn');
const adminBtn = document.getElementById('admin-btn');
const roleInput = document.getElementById('roleInput');

doctorBtn.addEventListener('click', () => {
  doctorBtn.classList.add('active');
  adminBtn.classList.remove('active');
  roleInput.value = 'doctor';
});

adminBtn.addEventListener('click', () => {
  adminBtn.classList.add('active');
  doctorBtn.classList.remove('active');
  roleInput.value = 'admin';
});
</script>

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
<!--End of Tawk.to Script-->

</body>
</html>
