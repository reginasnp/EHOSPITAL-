<?php
session_start();
require_once 'connection.php';

// Cek user login dan role pasien
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

$sql = "
    SELECT 
        users.id AS patient_id,
        patients.name AS full_name,
        patients.phone,
        patients.email
    FROM users
    LEFT JOIN patients ON users.id = patients.id
    WHERE users.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// --- Ambil data statistik ---
function countItems($conn, $table, $user_id, $extraCondition = '') {

    // Tabel yang diperbolehkan
    $allowedTables = ['appointments', 'medical_records', 'prescriptions'];
    if (!in_array($table, $allowedTables)) {
        die("Invalid table name: " . htmlspecialchars($table));
    }

    // Buat query
    $query = "SELECT COUNT(*) AS count FROM $table WHERE user_id = ? $extraCondition";

    $stmt = $conn->prepare($query);

    // Jika prepare gagal, tunjukkan error
    if (!$stmt) {
        die("SQL Prepare Error: " . $conn->error . "<br>Query: $query");
    }

    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'] ?? 0;
    $stmt->close();

    return $count;
}


$appointment_count = countItems($conn, 'appointments', $user_id, "AND appointment_datetime >= NOW()");
$record_count = countItems($conn, 'medical_records', $user_id);
$prescription_count = countItems($conn, 'prescriptions', $user_id, "AND status='active'");

// --- Data appointment (limit 2) ---
$stmt = $conn->prepare("SELECT id, doctor_name, specialty, appointment_datetime, status FROM appointments WHERE user_id = ? AND appointment_datetime >= NOW() ORDER BY appointment_datetime LIMIT 2");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// --- Data medical records (limit 2) ---
$stmt = $conn->prepare("SELECT title, provider, record_date, notes, file_path FROM medical_records WHERE user_id = ? ORDER BY record_date DESC LIMIT 2");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$medical_records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// --- Data prescriptions aktif (limit 2) ---
$stmt = $conn->prepare("SELECT medication_name, dosage, instructions, prescribed_by, prescribed_date FROM prescriptions WHERE user_id = ? AND status='active' ORDER BY prescribed_date DESC LIMIT 2");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$prescriptions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// --- Last Visit ---
$stmt = $conn->prepare("SELECT appointment_datetime FROM appointments WHERE user_id = ? AND appointment_datetime < NOW() ORDER BY appointment_datetime DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$last_visit = $stmt->get_result()->fetch_assoc()['appointment_datetime'] ?? null;
$stmt->close();

$conn->close();

$last_visit_display = $last_visit ? date('M d, Y', strtotime($last_visit)) : 'No visit yet';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Patient Portal | eHospital</title>
<style>
  
  @import url('https://fonts.googleapis.com/css2?family=Inter&display=swap');
  body {
    font-family: 'Inter', sans-serif;
    margin: 0; background-color: #f9fafb;
    color: #111827;
  }
  a {
    color: #2563eb; text-decoration: none;
  }
  a:hover {
    text-decoration: underline;
  }
  .container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1rem;
  }
  /* Header */
  header {
    background: #fff;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 1px 4px rgb(0 0 0 / 0.1);
  }
  header .logo {
    font-weight: 700; font-size: 1.25rem; color: #2563eb;
    display: flex; align-items: center; gap: 0.25rem;
  }
  header .logo svg {
    width: 24px; height: 24px; fill: #2563eb;
  }
  header .logout-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  header .logout-btn:hover {
    background: #1e40af;
  }

  h1 {
    font-weight: 700; font-size: 1.875rem; margin-bottom: 0.25rem;
  }
  p.subtitle {
    color: #6b7280; margin-top: 0; margin-bottom: 1.5rem;
  }


  /* Stats cards row */
  .stats-row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 2rem;
  }
  .stats-card {
    background: white;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
    flex: 1 1 230px;
    display: flex;
    align-items: center;
    padding: 1rem 1.25rem;
    gap: 1rem;
  }
  .stats-icon {
    border-radius: 0.5rem;
    padding: 0.75rem;
    svg {
      width: 24px; height: 24px;
    }
  }
  .stats-icon.appointments {
    background: rgba(37, 99, 235, 0.1);
    color: #2563eb;
  }
  .stats-icon.records {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
  }
  .stats-icon.prescriptions {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
  }
  .stats-icon.last-visit {
    background: rgba(249, 115, 22, 0.1);
    color: #f97316;
  }
  .stats-content {
    display: flex;
    flex-direction: column;
  }
  .stats-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #4b5563;
    margin-bottom: 0.25rem;
  }
  .stats-value {
    font-size: 1.125rem;
    font-weight: 700;
  }

  /* Main dashboard content */
  .dashboard-main {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
  }
  .main-left {
    flex: 1 1 700px;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }
  .main-right {
    flex: 0 0 320px;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  /* Cards base style */
  .card {
    background: white;
    border-radius: 0.75rem;
    box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
    padding: 1rem 1.5rem;
  }

  /* Upcoming Appointments */
 /* Styling card dan header */
.card {
  background: white;
  border-radius: 0.75rem;
  box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
  padding: 1rem 1.5rem;
  margin-bottom: 2rem;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.75rem;
  font-weight: 700;
  font-size: 1.125rem;
}

/* Tombol biru "Book Appointment" */
button.book-btn {
  background: #0051ff;        /* Biru cerah solid */
  color: white;               /* Teks putih */
  padding: 0.6rem 1.2rem;     /* Padding nyaman */
  border: none;
  border-radius: 8px;         /* Sudut membulat */
  cursor: pointer;
  font-weight: 700;
  font-size: 1rem;
  transition: background-color 0.5s ease;
}

button.book-btn:hover {
  background: #003bb5;        /* Warna biru gelap saat hover */
}

/* Styling list appointment */
.appointment-item {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 0.75rem;
  margin-bottom: 0.5rem;
  display: flex;
  gap: 0.85rem;
  align-items: center;
}

.appt-icon {
  width: 40px;
  height: 40px;
  background: #dbeafe;
  border-radius: 9999px;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #2563eb;
  font-size: 20px;
}

.appt-details {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.appt-doctor {
  font-weight: 600;
  font-size: 1rem;
  color: #1e293b;
}

.appt-specialty {
  font-size: 0.875rem;
  color: #64748b;
  margin: 0.15rem 0;
}

.appt-time {
  font-size: 0.8rem;
  color: #94a3b8;
}

.status-tag {
  padding: 0.15rem 0.5rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
  color: white;
  text-transform: capitalize;
  margin-right: 0.5rem;
}

.status-pending {
  background-color: #fde68a;
  color: #92400e;
}

.status-confirmed {
  background-color: #0ea5e9;
}

button.reschedule-btn {
  border: 1.5px solid #cbd5e1;
  background: white;
  border-radius: 0.375rem;
  padding: 0.3rem 0.7rem;
  font-weight: 600;
  color: #374151;
  cursor: pointer;
  transition: background-color 0.2s, border-color 0.2s;
}

button.reschedule-btn:hover {
  background-color: #2563eb;
  border-color: #2563eb;
  color: white;
}
.cancel-btn {
    background: #ff4d4d;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
}

.cancel-btn:hover {
    background:#e04242;
}

  /* Medical Records */
  .record-item {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    margin-bottom: 0.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .record-title {
    font-weight: 600;
    color: #1e293b;
  }
  .record-subtitle {
    color: #64748b;
    font-size: 0.875rem;
  }
  .record-type {
    background-color: #e0e7ff;
    color: #3730a3;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.75rem;
    white-space: nowrap;
  }

  /* Prescriptions */
  .prescription-item {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    margin-bottom: 0.5rem;
  }
  .prescription-header {
    display: flex;
    justify-content: space-between;
    color: #8b5cf6;
    font-weight: 600;
  }
  .prescription-details {
    color: #475569;
    font-size: 0.875rem;
    margin-top: 0.3rem;
  }
  .prescription-date {
    font-size: 0.75rem;
    color: #94a3b8;
    margin-top: 0.2rem;
  }
  .prescription-status {
    background-color: #d8b4fe;
    color: #5b21b6;
    padding: 0.15rem 0.5rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.75rem;
  }

  /* Profile Info */
  .profile-card {
    background: white;
    border-radius: 0.75rem;
    padding: 1rem 1.5rem;
    box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
  }
  .profile-card h3 {
    margin-top: 0; margin-bottom: 1rem;
    font-weight: 700;
  }
  .profile-item {
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: #374151;
  }
  .profile-item svg {
    width: 18px;
    height: 18px;
    color: #6b7280;
  }
  button.edit-profile {
    width: 100%;
    padding: 0.5rem 0;
    background: #2563eb;
    border: none;
    border-radius: 0.375rem;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  button.edit-profile:hover {
    background: #1e40af;
  }

  /* Emergency Card */
  .emergency-card {
    background: white;
    border-radius: 0.75rem;
    padding: 1rem 1.5rem;
    box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
  }
  .emergency-card h3 {
    margin-top: 0; margin-bottom: 1rem;
    font-weight: 700;
  }
  .emergency-card p {
    margin-bottom: 1rem;
    color: #374151;
  }
  button.call-emergency {
    width: 100%;
    padding: 0.5rem 0;
    background: #dc2626;
    border: none;
    color: white;
    font-weight: 600;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  button.call-emergency:hover {
    background: #b91c1c;
  }

  /* Quick Actions */
  .quick-actions {
    background: white;
    border-radius: 0.75rem;
    padding: 1rem 1.5rem;
    box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
  }
  .quick-actions h3 {
    margin-top: 0; margin-bottom: 1rem;
    font-weight: 700;
  }
  .quick-actions button {
    width: 100%;
    background: transparent;
    border: 1.5px solid #cbd5e1;
    border-radius: 0.375rem;
    padding: 0.5rem 0.75rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #374151;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: background-color 0.2s, border-color 0.2s, color 0.2s;
  }
  .quick-actions button:hover {
    background-color: #2563eb;
    border-color: #2563eb;
    color: white;
  }
  .quick-actions button svg {
    width: 16px; height: 16px;
  }
</style>
</head>
<body>

<header class="dash-header">
    <div class="header-left">
        <a href="patient_dashboard.php" class="logo">
            <svg viewBox="0 0 64 64"><path d="M8 32h8l8-16 8 32 8-16 8 16h8" stroke="#2563EB" fill="none" stroke-width="4" stroke-linejoin="round"/></svg>
            <span>eHospital</span>
        </a>
    </div>

    <div class="header-right">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<main class="container">
  <h1>Welcome back, <?= htmlspecialchars($user_name) ?></h1>
  <p class="subtitle">Here's your health dashboard overview</p>

  <section class="stats-row">
    <div class="stats-card">
      <div class="stats-icon appointments">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="24" height="24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10m-5 8h.01M12 21c6 0 9-3 9-7h-18c0 4 3 7 9 7z"/>
        </svg>
      </div>
      <div class="stats-content">
        <span class="stats-label">Upcoming</span>
        <span class="stats-value"><?= $appointment_count ?> Appointments</span>
      </div>
    </div>

    <div class="stats-card">
      <div class="stats-icon records">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="24" height="24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 16h.01M17 16h.01M12 20c4.418 0 8-3.582 8-8s-3.582-8-8-8-8 3.582-8 8 3.582 8 8 8z"/>
        </svg>
      </div>
      <div class="stats-content">
        <span class="stats-label">Records</span>
        <span class="stats-value"><?= $record_count ?> Documents</span>
      </div>
    </div>

    <div class="stats-card">
      <div class="stats-icon prescriptions">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="24" height="24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121a3 3 0 010-4.242m2.12 2.12a3 3 0 01-4.243 0M4 20l16-16"/>
        </svg>
      </div>
      <div class="stats-content">
        <span class="stats-label">Prescriptions</span>
        <span class="stats-value"><?= $prescription_count ?> Active</span>
      </div>
    </div>

    <div class="stats-card">
      <div class="stats-icon last-visit">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="24" height="24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-3.866 0-7 3.134-7 7 0 1.381.445 2.65 1.197 3.656a9 9 0 0010.607-10.607A4.973 4.973 0 0012 8z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 12v3l2 2"/>
        </svg>
      </div>
      <div class="stats-content">
        <span class="stats-label">Last Visit</span>
        <span class="stats-value"><?= $last_visit_display ?></span>
      </div>
    </div>
  </section>

  <div class="dashboard-main">
    <div class="main-left">
      <section class="card" aria-label="Upcoming appointments">
        <div class="card-header">
          <span>Upcoming Appointments</span>
          <a href="book_appointment.php" class="book-btn" aria-label="Book new appointment">
            Book Appointment
          </a>
        </div>

        <?php if (count($appointments) > 0): ?>
          <?php foreach ($appointments as $appt): 
            $statusClass = $appt['status'] === 'confirmed' ? 'status-confirmed' : 'status-pending';
          ?>
            <div class="appointment-item">
              <div class="appt-icon" aria-hidden="true">&#128100;</div>

              <div class="appt-details">
                <div class="appt-doctor"><?= htmlspecialchars($appt['doctor_name']) ?></div>
                <div class="appt-specialty"><?= htmlspecialchars($appt['specialty']) ?></div>
                <div class="appt-time">
                  <?= date('M j, Y \a\t g:i A', strtotime($appt['appointment_datetime'])) ?>
                </div>
              </div>

              <div style="display:flex;align-items:center;gap: 8px">
                <span class="status-tag <?= $statusClass ?>">
                  <?= htmlspecialchars($appt['status']) ?>
                </span>

                <!-- Reschedule -->
                <button class="reschedule-btn"
                  onclick="window.location.href='reschedule.php?id=<?= $appt['id'] ?>'">
                  Reschedule
                </button>

                <!-- Cancel button jika belum cancelled -->
                <?php if ($appt['status'] !== 'cancelled'): ?>
                  <button class="cancel-btn"
                    onclick="if(confirm('Cancel this appointment?')) window.location.href='cancel_appointment.php?id=<?= $appt['id'] ?>'">
                    Cancel
                  </button>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        
        <?php else: ?>
            <p>No upcoming appointments.</p>
        <?php endif; ?>
    </section>


      <section class="card" aria-label="Medical records">
        <h3 style="margin-bottom:0.5rem;">Medical Records</h3>
        <p style="color:#6b7280; font-size:0.9rem; margin-top:0; margin-bottom:1rem;">Access your health documents and reports</p>
        <?php if (count($medical_records) > 0): ?>
          <?php foreach ($medical_records as $record): ?>
            <div class="record-item">
              <div>
                <div class="record-title"><?= htmlspecialchars($record['title']) ?></div>
                <div class="record-subtitle"><?= htmlspecialchars($record['provider']) ?> &middot; <?= date('Y-m-d', strtotime($record['record_date'])) ?></div>
              <?php if(!empty($record['notes'])): ?>
        <div class="record-notes"><?= htmlspecialchars($record['notes']) ?></div>
      <?php endif; ?>
    </div>
    <div class="record-type">Routine</div>
    <?php if(!empty($record['file_path'])): ?>
      <a href="<?= htmlspecialchars($record['file_path']) ?>" target="_blank">View File</a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
        <?php else: ?>
          <p>No medical records found.</p>
        <?php endif; ?>
      </section>

      <section class="card" aria-label="Active prescriptions">
        <h3 style="margin-bottom:0.5rem;">Active Prescriptions</h3>
        <p style="color:#6b7280; font-size:0.9rem; margin-top:0; margin-bottom:1rem;">Your current medications and instructions</p>
        <?php if (count($prescriptions) > 0): ?>
          <?php foreach ($prescriptions as $rx): ?>
            <div class="prescription-item">
              <div class="prescription-header">
                <?= htmlspecialchars($rx['medication_name']) ?> <?= htmlspecialchars($rx['dosage']) ?>
                <span class="prescription-status">Active</span>
              </div>
              <div class="prescription-details"><?= htmlspecialchars($rx['instructions']) ?></div>
              <div class="prescription-date">Prescribed by <?= htmlspecialchars($rx['prescribed_by']) ?> on <?= date('Y-m-d', strtotime($rx['prescribed_date'])) ?></div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No active prescriptions.</p>
        <?php endif; ?>
      </section>
    </div>

    <aside class="main-right" aria-label="Sidebar">
      <section class="profile-card">
        <h3>Profile Information</h3>
        <div class="profile-item">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196z"/></svg>
          <span>Full Name: <?= htmlspecialchars($user['full_name'] ?? 'Not Provided') ?></span>
        </div>
        <div class="profile-item">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 00-5.656 0"/></svg>
          <span>Patient ID: <?= htmlspecialchars($user_id) ?></span>
        </div>
        <div class="profile-item">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8"/></svg>
         <span>Phone: <?= htmlspecialchars($user['phone'] ?? 'Not Provided') ?></span>
        </div>
        <div class="profile-item">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 01-8 0"/></svg>
         <span>Email: <?= htmlspecialchars($user['email'] ?? 'Not Provided') ?></span>
        </div>
        <button class="edit-profile" onclick="window.location.href='profile_edit.php'">Edit Profile</button>
      </section>

      <section class="emergency-card">
    <h3>Emergency</h3>
    <p>24/7 Emergency Hotline</p>
    <p><strong>021-555-1234</strong></p>
    <button class="call-emergency" onclick="if(confirm('Hubungi ambulans sekarang?')) window.location.href='tel:0215551234';">
        Call Emergency
    </button>
</section>
      
      <section class="quick-actions">
    <h3>Quick Actions</h3>

    <!-- DOWNLOAD MEDICAL RECORDS -->
    <button onclick="window.location.href='medical_records.php'">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12v8m0 0l-4-4m4 4l4-4m-4-8v7"/>
        </svg>
        Download Records
    </button>

    <!-- REFILL PRESCRIPTION -->
    <button onclick="window.location.href='refill_prescription.php'">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0h-6m6 0v6m-6-6v6"/>
        </svg>
        Refill Prescription
    </button>

    <!-- VIEW HISTORY -->
    <button onclick="window.location.href='history.php'">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" aria-hidden="true" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/>
        </svg>
        View History
    </button>
</section>
    </aside>
  </div>
</main>
</body>
</html>
