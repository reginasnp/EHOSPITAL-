<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ehospital_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Cek apakah user sudah login dan role = doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Fungsi bantu buat ambil inisial nama depan dan belakang (misal Sarah Johnson -> SJ)
function getInitials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    foreach ($parts as $part) {
        $initials .= strtoupper(substr($part, 0, 1));
    }
    return $initials;
}

// Ambil profil doctor (misal dapat spesialisasi, phone, license_no), contoh table staff_users:
$stmt = $conn->prepare("SELECT specialization, phone, license_no FROM staff_users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($specialization, $phone, $license_no);
$stmt->fetch();
$stmt->close();

// Ambil jumlah pasien hari ini, minggu ini dll (contoh dari tabel appointments)
$today = date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week'));
$week_end = date('Y-m-d', strtotime('sunday this week'));

// 1. Count today's patients
$stmt = $conn->prepare("SELECT COUNT(DISTINCT patient_id) FROM appointments WHERE doctor_id=? AND DATE(appointment_time)=?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$stmt->bind_result($todays_patient_count);
$stmt->fetch();
$stmt->close();

// 2. Count this week's patients
$stmt = $conn->prepare("SELECT COUNT(DISTINCT patient_id) FROM appointments WHERE doctor_id=? AND DATE(appointment_time) BETWEEN ? AND ?");
$stmt->bind_param("iss", $user_id, $week_start, $week_end);
$stmt->execute();
$stmt->bind_result($weekly_patient_count);
$stmt->fetch();
$stmt->close();

// 3. Count pending reports (contoh simple query dengan status 'pending')
$stmt = $conn->prepare("SELECT COUNT(*) FROM reports WHERE doctor_id=? AND status='pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($pending_reports);
$stmt->fetch();
$stmt->close();

// 4. Ambil next appointment
$stmt = $conn->prepare("SELECT appointment_time FROM appointments WHERE doctor_id=? AND appointment_time > NOW() ORDER BY appointment_time ASC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($next_appointment_time);
$stmt->fetch();
$stmt->close();
$next_appointment_display = $next_appointment_time ? date('h:i A', strtotime($next_appointment_time)) : 'No upcoming';

// 5. Ambil jadwal hari ini (appointment + patient info)
$stmt = $conn->prepare(
    "SELECT p.name patient_name, p.patient_code, a.appointment_time, a.status, a.mode, a.title
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    WHERE a.doctor_id = ? AND DATE(a.appointment_time) = ?
    ORDER BY a.appointment_time ASC"
);
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// 6. Ambil pasien terbaru (treatment terakhir dokter) - contoh limit 3
$stmt = $conn->prepare(
    "SELECT p.name, p.patient_code, max(a.appointment_time) last_visit, p.condition
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    WHERE a.doctor_id = ?
    GROUP BY p.id, p.name, p.patient_code, p.condition
    ORDER BY last_visit DESC
    LIMIT 3"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$recent_patients = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Doctor Dashboard | eHospital</title>
<style>
  /* Simple clean style for dashboard, adapt as needed */
  body { font-family: Arial, sans-serif; margin:0; background:#f9f9fb; color:#222; }
  header {
    background: white; padding: 16px 40px; display: flex; justify-content: space-between; align-items: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }
  header .logo { font-weight: 700; color: #00a1a1; font-size: 1.4rem; }
  header button {
    background: #333; color: white; border-radius: 4px; border:none; padding: 8px 14px; cursor:pointer;
    font-weight: 600;
  }
  header button:hover { background: #007575; }
  main.container { max-width: 1200px; margin: 30px auto; padding: 0 20px; display: grid; grid-template-columns: 3fr 1fr; gap: 25px; }

  /* Greeting */
  .greeting h1 { font-weight: 700; font-size: 2rem; margin-bottom: 6px; }
  .greeting p { color: #555; }

  /* Statistics Cards */
  .stats {
    display: flex; gap: 20px; margin: 30px 0 40px;
  }
  .card {
    background: white; padding: 20px 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.07); flex: 1;
    display: flex; align-items: center; justify-content: space-between;
  }
  .card-icon {
    font-size: 1.8rem; color: #00a1a1;
  }
  .card-text { font-weight: 700; font-size: 1.2rem; }

  /* Left sections */
  section { background: white; border-radius: 12px; padding: 20px 25px; box-shadow: 0 2px 6px rgba(0,0,0,0.07); margin-bottom: 25px; }
  section h2 { margin-bottom: 12px; font-weight: 700; font-size: 1.15rem; }
  section p.subtext { color: #777; margin-bottom: 20px; }

  /* Today's schedule list */
  ul.schedule-list { list-style: none; padding: 0; margin: 0; }
  ul.schedule-list li {
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid #eee; padding: 15px 0;
  }
  ul.schedule-list li:last-child { border: none; }

  .patient-info {
    display: flex; align-items: center; gap: 15px; flex: 1;
  }
  .avatar-circle {
    background: #00a1a1; color: white; font-weight: 700; font-size: 1.1rem;
    width: 44px; height: 44px; border-radius: 50%; display: flex; justify-content: center; align-items: center;
  }
  .appointment-details {
    display: flex; flex-direction: column;
  }
  .appointment-title { font-weight: 600; color: #333; }
  small {
    color: #666; font-size: 0.85rem; margin-top: 2px;
  }
  .patient-code {
    background: #eee; border-radius: 8px; padding: 2px 8px; font-size: 0.75rem; color: #666; margin-left: 8px;
  }
  .mode {
    margin-left: 10px;
    font-size: 0.85rem;
    color: #00a1a1;
    display: flex; align-items: center; gap: 6px;
  }
  .mode svg { width: 16px; height: 16px; fill: #00a1a1; }
  .appt-time {
    color: #222;
    font-weight: 700;
  }

  /* Status badges */
  .status {
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
    color: white;
    margin-right: 12px;
    text-transform: capitalize;
  }
  .confirmed {
    background: #007575;
  }
  .pending {
    background: #999;
  }

  /* View button */
  .view-btn {
    background: #007575;
    color: white;
    border-radius: 20px;
    font-weight: 600;
    border: none;
    padding: 7px 16px;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  .view-btn:hover {
    background: #005050;
  }

  /* Recent patients table */
  table {
    width: 100%; border-collapse: collapse;
  }
  th, td {
    padding: 12px 16px; text-align: left; border-bottom: 1px solid #eee;
  }
  th { font-weight: 700; color: #007575; }

  .condition-badge {
    background: #aeeaea; 
    color: #007575; 
    padding: 4px 8px; border-radius: 12px; font-weight: 600; font-size: 0.85rem;
  }

  /* Sidebar */
  aside { display: flex; flex-direction: column; gap: 25px; }
  .profile {
    background: white; padding: 20px; border-radius: 12px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.07);
  }
  .profile .avatar {
    background: #007575; color: white; font-size: 2.2rem; font-weight: 700; width: 80px; height: 80px;
    border-radius: 50%; line-height: 80px; margin: 0 auto 15px;
  }
  .profile-name {
    font-weight: 700; font-size: 1.25rem; margin-bottom: 6px;
  }
  .profile-spec {
    font-weight: 600; background: #007575; color: white; display: inline-block; padding: 6px 16px; border-radius: 20px;
    margin-bottom: 14px;
  }
  .profile-info p {
    margin-bottom: 8px; color: #555;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    font-size: 0.9rem;
  }
  .profile-info svg { width: 18px; height: 18px; fill: #007575; }
  .edit-profile-btn {
    background: white; border: 2px solid #007575; color: #007575; padding: 10px 18px; font-weight: 600;
    border-radius: 20px; cursor: pointer;
    transition: background 0.3s ease, color 0.3s ease;
    width: 100%;
  }
  .edit-profile-btn:hover {
    background: #007575; color: white;
  }

  /* Quick actions */
  .quick-actions button {
    background: white; border: 2px solid #007575; padding: 10px; font-weight: 600;
    border-radius: 12px; color: #007575; width: 100%; cursor: pointer;
    display: flex; align-items: center; gap: 10px;
    transition: background 0.3s ease, color 0.3s ease;
  }
  .quick-actions button svg { width: 20px; height: 20px; fill: #007575; }
  .quick-actions button:hover {
    background: #007575; color: white;
  }

  /* Notifications */
  .notifications {
    background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.07);
  }
  .notifications h3 {
    margin-bottom: 14px;
    font-weight: 700;
    color: #007575;
  }
  .notifications ul {
    list-style: none; padding-left: 0;
  }
  .notifications ul li {
    margin-bottom: 10px;
    color: #333;
  }
  .notifications ul li .time {
    display: block;
    font-size: 0.85rem;
    color: #777;
  }
  .notifications a {
    display: inline-block;
    margin-top: 14px;
    color: #007575;
    font-weight: 600;
    cursor: pointer;
  }

  /* Responsive */
  @media(max-width: 900px) {
    main.container {
      grid-template-columns: 1fr;
    }
    aside { flex-direction: row; flex-wrap: wrap; gap: 15px; }
    .profile, .quick-actions, .notifications {
      flex: 1 1 300px;
    }
    .stats { flex-direction: column; gap: 15px; }
  }
</style>
</head>
<body>

<header>
  <div class="logo">eHospital</div>
  <form method="POST" action="logout.php" style="margin:0;">
    <button type="submit">Logout</button>
  </form>
</header>

<main class="container">
  <div>
    <section class="greeting" aria-label="Greeting section">
      <h1>Good morning, Dr. <?= htmlspecialchars($user_name) ?></h1>
      <p>You have <?= $todays_patient_count ?> appointment<?= ($todays_patient_count != 1) ? 's' : '' ?> scheduled for today</p>
    </section>

    <div class="stats" aria-label="Doctor statistics summary">
      <div class="card" aria-label="Number of patients today">
        <div class="card-text"><?= $todays_patient_count ?></div>
        <div class="card-icon" aria-hidden="true">👥</div>
      </div>
      <div class="card" aria-label="Number of patients this week">
        <div class="card-text"><?= $weekly_patient_count ?></div>
        <div class="card-icon" aria-hidden="true">📅</div>
      </div>
      <div class="card" aria-label="Number of pending reports">
        <div class="card-text"><?= $pending_reports ?></div>
        <div class="card-icon" aria-hidden="true">📝</div>
      </div>
      <div class="card" aria-label="Next appointment time">
        <div class="card-text"><?= $next_appointment_display ?></div>
        <div class="card-icon" aria-hidden="true">⏰</div>
      </div>
    </div>

    <section aria-labelledby="todays-schedule-title">
      <h2 id="todays-schedule-title">Today's Schedule</h2>
      <p class="subtext"><?= date('l, F j, Y') ?></p>

      <ul class="schedule-list">
        <?php if (count($appointments) > 0): ?>
          <?php foreach ($appointments as $appt): ?>
          <li>
            <div class="patient-info">
              <div class="avatar-circle" aria-hidden="true"><?= getInitials($appt['patient_name']) ?></div>
              <div class="appointment-details">
                <div>
                  <span class="appointment-title"><?= htmlspecialchars($appt['patient_name']) ?></span>
                  <span class="patient-code"><?= htmlspecialchars($appt['patient_code']) ?></span>
                </div>
                <small><?= htmlspecialchars($appt['title']) ?></small>
                <small class="appt-time"><?= date('h:i A', strtotime($appt['appointment_time'])) ?></small>

                <div class="mode" aria-label="Appointment mode: <?= ($appt['mode'] === 'video') ? 'Video' : 'In-Person' ?>">
                  <?= ($appt['mode'] === 'video') ?
                    '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M17 10.5V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3.5l4 4v-11z"/></svg> Video' : 
                    '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 7h6v10H3zM10 7h11l-5.5 5L21 17H10z"/></svg> In-Person' ?>
                </div>
              </div>
            </div>
            <div>
              <span class="status <?= ($appt['status'] === 'confirmed') ? 'confirmed' : 'pending' ?>"><?= htmlspecialchars($appt['status']) ?></span>
              <button class="view-btn" onclick="alert('View appointment details for <?= htmlspecialchars(addslashes($appt['patient_name'])) ?>');">View</button>
            </div>
          </li>
          <?php endforeach; ?>
        <?php else: ?>
          <li>No appointments today.</li>
        <?php endif; ?>
      </ul>
    </section>

    <section aria-labelledby="recent-patients-title">
      <h2 id="recent-patients-title">Recent Patients</h2>
      <p class="subtext">Patients you've treated recently</p>

      <?php if (count($recent_patients) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Patient</th>
            <th>Patient ID</th>
            <th>Last Visit</th>
            <th>Condition</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recent_patients as $patient): ?>
          <tr>
            <td><?= htmlspecialchars($patient['name']) ?></td>
            <td><?= htmlspecialchars($patient['patient_code']) ?></td>
            <td><?= htmlspecialchars($patient['last_visit']) ?></td>
            <td><span class="condition-badge"><?= htmlspecialchars($patient['condition']) ?></span></td>
            <td><button class="view-btn" onclick="alert('View records for <?= htmlspecialchars(addslashes($patient['name'])) ?>');">View Records</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <p>No recent patients found.</p>
      <?php endif; ?>
    </section>
  </div>

  <aside>
    <section class="profile" aria-labelledby="profile-label">
      <h2 id="profile-label" class="sr-only">Your Profile</h2>
      <div class="avatar" aria-label="User initials <?= getInitials($user_name) ?>"><?= getInitials($user_name) ?></div>
      <div class="profile-name"><?= htmlspecialchars($user_name) ?></div>
      <div class="profile-spec"><?= htmlspecialchars($specialization ?: 'Senior Consultant') ?></div>
      <div class="profile-info">
        <p><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 8a2 2 0 0 1 2-2h2l2 3 3-3 3 3 2-3h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-3l-6 3-3-3H5a2 2 0 0 1-2-2z"/></svg><span><?= $phone ?: '[...]' ?></span></p>
        <p><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6 2h12v4H6zM9 11h6v4H9z"/></svg><span>License No. <?= $license_no ?: '[...]' ?></span></p>
      </div>
      <button class="edit-profile-btn" onclick="alert('Edit profile clicked')">Edit Profile</button>
    </section>

    <section class="quick-actions" aria-label="Quick actions">
      <button><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v18m9-9H3"/></svg> Write Prescription</button>
      <button><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h7"/></svg> Patient Directory</button>
      <button><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 8h18M3 16h18M7 8v8"/></svg> View Calendar</button>
      <button><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M9 7h6M9 12h6M9 17h6"/></svg> Reports &amp; Analytics</button>
    </section>

    <section class="notifications" aria-label="Recent notifications">
      <h3>Recent Notifications</h3>
      <ul>
        <li>New appointment request <span class="time">5 minutes ago</span></li>
        <li>Lab results available <span class="time">1 hour ago</span></li>
        <li>Patient message received <span class="time">2 hours ago</span></li>
      </ul>
      <a href="#" onclick="alert('View all notifications clicked'); return false;">View all notifications</a>
    </section>
  </aside>
</main>

<style>
  .sr-only {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0,0,0,0) !important;
    white-space: nowrap !important;
    border: 0 !important;
  }
</style>

</body>
</html>