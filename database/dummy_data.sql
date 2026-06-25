-- Dummy Database untuk Absensi Security GPA
-- Import file ini ke MySQL jika tidak menggunakan Laravel Seeder

CREATE DATABASE IF NOT EXISTS absensi_security CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE absensi_security;

-- Tabel Departments
CREATE TABLE IF NOT EXISTS departments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Tabel Employees
CREATE TABLE IF NOT EXISTS employees (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    employee_code VARCHAR(255) NOT NULL UNIQUE,
    department_id BIGINT UNSIGNED NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- Tabel Shifts
CREATE TABLE IF NOT EXISTS shifts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Tabel Attendances
CREATE TABLE IF NOT EXISTS attendances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT UNSIGNED NOT NULL,
    shift_id BIGINT UNSIGNED NOT NULL,
    attendance_date DATE NOT NULL,
    check_in_time TIME NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    distance_from_office DECIMAL(8, 2) NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    status ENUM('on_time', 'late') DEFAULT 'on_time',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_attendance (employee_id, attendance_date, shift_id),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (shift_id) REFERENCES shifts(id) ON DELETE CASCADE
);

-- Data Dummy
INSERT INTO departments (name, code, created_at, updated_at) VALUES
('Security GPA', 'SEC-GPA', NOW(), NOW());

INSERT INTO employees (name, employee_code, department_id, is_active, created_at, updated_at) VALUES
('Timot', 'SEC-001', 1, 1, NOW(), NOW()),
('Timoty', 'SEC-002', 1, 1, NOW(), NOW()),
('Timoti', 'SEC-003', 1, 1, NOW(), NOW()),
('Timothy', 'SEC-004', 1, 1, NOW(), NOW()),
('Timotot', 'SEC-005', 1, 1, NOW(), NOW());

INSERT INTO shifts (name, start_time, end_time, is_active, created_at, updated_at) VALUES
('Shift Pagi', '07:00:00', '14:00:00', 1, NOW(), NOW()),
('Shift Siang', '14:00:00', '21:00:00', 1, NOW(), NOW()),
('Shift Malam', '21:00:00', '04:00:00', 1, NOW(), NOW());
