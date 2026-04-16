
CREATE DATABASE IF NOT EXISTS arms_db;
USE arms_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    role VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('pending','approved','deactivated') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reset_token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    oi_art_number VARCHAR(100) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender VARCHAR(20) DEFAULT NULL,
    current_phase ENUM('Pre-ART','ART') NOT NULL DEFAULT 'Pre-ART',
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    transfer_status VARCHAR(50) NOT NULL DEFAULT 'None',
    phone VARCHAR(30) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS patient_transfers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    transfer_type ENUM('Transfer In','Transfer Out') NOT NULL,
    facility_name VARCHAR(150) NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transfers_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    status ENUM('Scheduled','Completed','Missed') NOT NULL DEFAULT 'Scheduled',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS appointment_flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    patient_id INT NOT NULL,
    flag_label VARCHAR(50) NOT NULL,
    days_missed INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_flags_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    CONSTRAINT fk_flags_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lab_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    test_type VARCHAR(50) NOT NULL,
    numeric_result DECIMAL(10,2) DEFAULT NULL,
    text_result VARCHAR(255) DEFAULT NULL,
    result_status ENUM('Pending','Issued') NOT NULL DEFAULT 'Pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    result_date DATE DEFAULT NULL,
    CONSTRAINT fk_lab_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    medication VARCHAR(150) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    dispensing_status ENUM('Pending','Prescribed','Dispensed','Out of Stock') NOT NULL DEFAULT 'Pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    dispensed_at DATETIME DEFAULT NULL,
    CONSTRAINT fk_prescriptions_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT DEFAULT NULL,
    recipient_role VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    read_status ENUM('Unread','Read') NOT NULL DEFAULT 'Unread',
    read_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL
);

INSERT INTO patients (oi_art_number, first_name, last_name, gender, current_phase, status, transfer_status, phone, notes)
SELECT * FROM (
    SELECT 'OI-0001', 'John', 'Doe', 'Male', 'ART', 'Active', 'None', '0771111111', 'Seed patient record'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM patients WHERE oi_art_number = 'OI-0001');

INSERT INTO patients (oi_art_number, first_name, last_name, gender, current_phase, status, transfer_status, phone, notes)
SELECT * FROM (
    SELECT 'OI-0002', 'Mary', 'Ncube', 'Female', 'Pre-ART', 'Active', 'None', '0772222222', 'Seed patient record'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM patients WHERE oi_art_number = 'OI-0002');

INSERT INTO appointments (patient_id, appointment_date, status, notes)
SELECT p.id, CURDATE(), 'Scheduled', 'Seed appointment'
FROM patients p
WHERE p.oi_art_number = 'OI-0001'
AND NOT EXISTS (SELECT 1 FROM appointments a WHERE a.patient_id = p.id);

INSERT INTO lab_tests (patient_id, test_type, numeric_result, text_result, result_status, notes, result_date)
SELECT p.id, 'CD4', 185, '', 'Issued', 'Seed lab result', CURDATE()
FROM patients p
WHERE p.oi_art_number = 'OI-0001'
AND NOT EXISTS (SELECT 1 FROM lab_tests l WHERE l.patient_id = p.id);

INSERT INTO prescriptions (patient_id, medication, quantity, dispensing_status, notes, dispensed_at)
SELECT p.id, 'TLD', 30, 'Pending', 'Seed prescription', NULL
FROM patients p
WHERE p.oi_art_number = 'OI-0002'
AND NOT EXISTS (SELECT 1 FROM prescriptions pr WHERE pr.patient_id = p.id);

INSERT INTO notifications (patient_id, recipient_role, message, read_status)
SELECT p.id, 'Administrator', 'Seed notification for admin', 'Unread'
FROM patients p
WHERE p.oi_art_number = 'OI-0001'
AND NOT EXISTS (SELECT 1 FROM notifications n WHERE n.patient_id = p.id AND n.recipient_role='Administrator');
