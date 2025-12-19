-- 1. Pastikan database sudah ada
CREATE DATABASE IF NOT EXISTS ehospital_db;
USE ehospital_db;

-- 2. Tabel users (kamu sudah buat, ini buat jaga kalau belum)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('patient','doctor','admin') NOT NULL DEFAULT 'patient',
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel appointments
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_name VARCHAR(255) NOT NULL,
    specialty VARCHAR(100) DEFAULT NULL,
    appointment_datetime DATETIME NOT NULL,
    status ENUM('confirmed','pending','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Tabel medical_records
CREATE TABLE IF NOT EXISTS medical_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    provider VARCHAR(255) DEFAULT NULL,
    record_date DATE DEFAULT NULL,
    notes TEXT,
    file_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Tabel prescriptions
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    medication_name VARCHAR(255) NOT NULL,
    dosage VARCHAR(100) DEFAULT NULL,
    instructions VARCHAR(500) DEFAULT NULL,
    prescribed_by VARCHAR(255) DEFAULT NULL,
    prescribed_date DATE DEFAULT NULL,
    status ENUM('active','expired','stopped') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Sample users (if you already have users, skip duplicates)
INSERT IGNORE INTO users (id, email, password_hash, role, name)
VALUES
(1, 'patient@example.com', '$2y$10$examplehashedpassword', 'patient', 'John Doe'),
(2, 'doctor@example.com', '$2y$10$examplehashedpassword', 'doctor', 'Dr. Smith'),
(3, 'admin@example.com', '$2y$10$examplehashedpassword', 'admin', 'Admin User');

-- 7. Sample appointments for user_id = 1 (patient)
INSERT INTO appointments (user_id, doctor_name, specialty, appointment_datetime, status) VALUES
(1, 'Dr. Sarah Johnson', 'Cardiology', '2025-11-05 10:00:00', 'confirmed'),
(1, 'Dr. Michael Chen', 'General Physician', '2025-11-08 14:30:00', 'pending');

-- 8. Sample medical records for user_id = 1
INSERT INTO medical_records (user_id, title, provider, record_date, notes) VALUES
(1, 'Annual Checkup', 'Dr. Michael Chen', '2025-10-15', 'Routine annual checkup. Vitals stable.'),
(1, 'Blood Test Results', 'Lab Services', '2025-10-20', 'CBC and metabolic panel within normal range.');

-- 9. Sample prescriptions for user_id = 1
INSERT INTO prescriptions (user_id, medication_name, dosage, instructions, prescribed_by, prescribed_date, status) VALUES
(1, 'Lisinopril', '10mg', 'Take once daily in the morning', 'Dr. Sarah Johnson', '2025-10-18', 'active'),
(1, 'Vitamin D3', '1000 IU', 'Take one tablet daily with food', 'Dr. Michael Chen', '2025-10-18', 'active');

CREATE TABLE staff_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('doctor','admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
 CREATE TABLE patients (
    -> id INT PRIMARY KEY,
    -> name VARCHAR(100) NOT NULL,
    -> phone VARCHAR(20),
    -> email VARCHAR(100) NOT NULL,
    -> FOREIGN KEY (id) REFERENCES users(id) ON DELETE CASCADE
    -> );