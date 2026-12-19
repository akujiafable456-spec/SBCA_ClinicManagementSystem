-- SBCA Clinic Management System - MySQL Schema
-- Compatible with MySQL 8.0+, TiDB Cloud Serverless, and Aiven for MySQL

CREATE TABLE IF NOT EXISTS staff_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL DEFAULT '',
    failed_attempts INT NOT NULL DEFAULT 0,
    last_failed_attempt DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_health_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    age VARCHAR(20) DEFAULT '',
    sex VARCHAR(20) DEFAULT '',
    address TEXT,
    tel VARCHAR(50) DEFAULT '',
    date VARCHAR(50) DEFAULT '',
    grade VARCHAR(100) DEFAULT '',
    exam_age VARCHAR(20) DEFAULT '',
    weight VARCHAR(50) DEFAULT '',
    height VARCHAR(50) DEFAULT '',
    bp VARCHAR(50) DEFAULT '',
    mental_status VARCHAR(20) DEFAULT '',
    skin VARCHAR(20) DEFAULT '',
    headhair VARCHAR(20) DEFAULT '',
    vision_left VARCHAR(20) DEFAULT '',
    vision_right VARCHAR(20) DEFAULT '',
    ears VARCHAR(20) DEFAULT '',
    nose VARCHAR(20) DEFAULT '',
    throat VARCHAR(20) DEFAULT '',
    teeth VARCHAR(20) DEFAULT '',
    oral_hygiene VARCHAR(20) DEFAULT '',
    neck VARCHAR(20) DEFAULT '',
    thyroids VARCHAR(20) DEFAULT '',
    chestlungs VARCHAR(20) DEFAULT '',
    heart VARCHAR(20) DEFAULT '',
    abdomen VARCHAR(20) DEFAULT '',
    allergies VARCHAR(20) DEFAULT '',
    lmp_female VARCHAR(20) DEFAULT '',
    measles VARCHAR(20) DEFAULT '',
    mumps VARCHAR(20) DEFAULT '',
    diptheria VARCHAR(20) DEFAULT '',
    whooping_cough VARCHAR(20) DEFAULT '',
    smallpox VARCHAR(20) DEFAULT '',
    chickenpox VARCHAR(20) DEFAULT '',
    typhoid VARCHAR(20) DEFAULT '',
    blood_type VARCHAR(10) DEFAULT '',
    remarks TEXT,
    examiner VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS dental_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL DEFAULT '',
    age INT NOT NULL DEFAULT 0,
    sex VARCHAR(20) DEFAULT '',
    dob DATE NULL,
    contact VARCHAR(50) DEFAULT '',
    emergency_person VARCHAR(255) DEFAULT '',
    relationship VARCHAR(100) DEFAULT '',
    emergency_contact VARCHAR(50) DEFAULT '',
    date VARCHAR(50) DEFAULT '',
    level VARCHAR(100) DEFAULT '',
    last_visit VARCHAR(50) DEFAULT '',
    procedures TEXT,
    hygiene VARCHAR(50) DEFAULT '',
    ortho VARCHAR(20) DEFAULT '',
    prophy VARCHAR(50) DEFAULT '',
    restorations TINYINT(1) NOT NULL DEFAULT 0,
    extractions TINYINT(1) NOT NULL DEFAULT 0,
    tooth_chart TEXT,
    remarks TEXT,
    student_dentist VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vaccinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(255) NOT NULL,
    vaccine_name VARCHAR(255) NOT NULL,
    date1 DATE NULL,
    date2 DATE NULL,
    date3 DATE NULL,
    date4 DATE NULL,
    findings TEXT,
    treatment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin login: username = 'admin', password = 'ClinicAdmin123!'
-- Change this password immediately after first login in production.
INSERT IGNORE INTO staff_users (username, password, full_name)
VALUES ('admin', '$2y$10$pdHxP3AFypVwjD4L4Hzn2./J9hK2K/ovsEFiRJqE0zGF3.n.HKDGa', 'Clinic Administrator');
