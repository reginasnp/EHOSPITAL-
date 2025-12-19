<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all medical records
$sql = "SELECT * FROM medical_records WHERE user_id = ? ORDER BY record_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$medical_records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

// Categories
$categories = [
    "All",
    "Health Reports",
    "Lab Results",
    "Prescriptions",
    "Imaging",
    "Vaccines"
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Medical Records</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: Inter, sans-serif;
    background: #f9fafb;
    margin: 0;
    padding: 0;
}

/* Page container */
.page-container {
    padding: 2rem 2rem 4rem;
    max-width: 900px;
    margin: auto;
}

/* Page title */
.page-title {
    font-size: 1.8rem;
    font-weight: 600;
    margin: 0 0 1.2rem;
    text-align: center;
}

/* Modal card */
.modal {
    background: white;
    width: 100%;
    border-radius: 12px;
    padding: 1.8rem;
    box-shadow: 0 6px 25px rgb(0 0 0 / 0.12);
}

/* Tabs */
.tabs {
    display: flex;
    justify-content: center;
    gap: 0.7rem;
    flex-wrap: wrap;
    margin-bottom: 1.4rem;
}
.tab {
    padding: 8px 16px;
    background: #e5e7eb;
    border-radius: 20px;
    font-size: 0.9rem;
    cursor: pointer;
}
.tab.active {
    background: #2563eb;
    color: white;
}

/* Download All */
.download-all {
    background: #1d4ed8;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    display: inline-block;
    margin-bottom: 1.3rem;
}

/* Record items */
.record-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.record-item {
    background: #ffffff;
    padding: 1.2rem;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
}
.record-title {
    font-size: 1rem;
    font-weight: 600;
}
.record-meta {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 4px 0 8px;
}

/* Buttons */
.record-actions {
    margin-top: 6px;
}
.btn-view,
.btn-download {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.83rem;
    text-decoration: none;
    color: white;
    margin-right: 8px;
}
.btn-view {
    background: #1f2937;
}
.btn-download {
    background: #10b981;
}

/* BACK BUTTON - BOTTOM */
.back-wrapper {
    text-align: center;
    margin-top: 2rem;
}
.back-btn {
    padding: 10px 18px;
    background: #2563eb;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
}
</style>
</head>

<body>

<div class="page-container">

    <h2 class="page-title">Medical Records</h2>

    <div class="modal">

        <!-- Tabs -->
        <div class="tabs" id="tabs">
            <?php foreach ($categories as $i => $cat): ?>
                <div class="tab <?= $i === 0 ? 'active' : '' ?>"
                     onclick="filterRecords('<?= $cat ?>', event)">
                     <?= $cat ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Download All -->
        <a href="download_all_records.php" class="download-all">
            Download All Records (PDF)
        </a>

        <!-- Records List -->
        <div class="record-list" id="recordList">
            <?php foreach ($medical_records as $record): ?>
                <div class="record-item" data-type="<?= htmlspecialchars($record['category']) ?>">

                    <div class="record-title"><?= htmlspecialchars($record['title']) ?></div>

                    <div class="record-meta">
                        <?= htmlspecialchars($record['provider']) ?> •
                        <?= htmlspecialchars($record['record_date']) ?>
                    </div>

                    <div class="record-actions">
                        <?php if (!empty($record['file_path'])): ?>
                            <a href="<?= htmlspecialchars($record['file_path']) ?>" target="_blank" class="btn-view">View</a>
                            <a href="<?= htmlspecialchars($record['file_path']) ?>" download class="btn-download">Download</a>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

    </div> <!-- END MODAL -->

    <!-- BACK BUTTON – BOTTOM CENTER -->
    <div class="back-wrapper">
        <a class="back-btn" href="patient_dashboard.php"> Back to Dashboard</a>
    </div>

</div>

<script>
function filterRecords(category, e) {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    e.target.classList.add("active");

    document.querySelectorAll(".record-item").forEach(item => {
        if (category === "All" || item.dataset.type === category) {
            item.style.display = "block";
        } else {
            item.style.display = "none";
        }
    });
}
</script>

</body>
</html>
