-- ============================================================
--  ESTI College Grading Management System - Database Schema
--  MySQL / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS esti_cgms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE esti_cgms;

-- ── Users (Admin / Faculty login) ──────────────────────────
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,           -- bcrypt hash
    full_name   VARCHAR(100) NOT NULL,
    role        ENUM('admin','faculty') DEFAULT 'admin',
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Departments ────────────────────────────────────────────
CREATE TABLE departments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    dept_code       VARCHAR(20)  NOT NULL UNIQUE,
    dept_name       VARCHAR(150) NOT NULL,
    chairperson     VARCHAR(100),
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Faculty ────────────────────────────────────────────────
CREATE TABLE faculty (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id      VARCHAR(20)  NOT NULL UNIQUE,   -- e.g. F0001
    first_name      VARCHAR(60)  NOT NULL,
    last_name       VARCHAR(60)  NOT NULL,
    email           VARCHAR(100) UNIQUE,
    department_id   INT,
    position        ENUM('Instructor','Assistant Professor','Associate Professor','Professor') DEFAULT 'Instructor',
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- ── Subjects ───────────────────────────────────────────────
CREATE TABLE subjects (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    subject_code    VARCHAR(20)  NOT NULL UNIQUE,
    description     VARCHAR(200) NOT NULL,
    units           TINYINT      NOT NULL DEFAULT 3,
    type            ENUM('Major','GE','PE','Elective') DEFAULT 'Major',
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Students ───────────────────────────────────────────────
CREATE TABLE students (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_id      VARCHAR(20)  NOT NULL UNIQUE,   -- e.g. 20241001
    first_name      VARCHAR(60)  NOT NULL,
    last_name       VARCHAR(60)  NOT NULL,
    email           VARCHAR(100) UNIQUE,
    course          VARCHAR(20)  NOT NULL,           -- BSIT / BSA / BEED …
    year_level      ENUM('1st Year','2nd Year','3rd Year','4th Year') DEFAULT '1st Year',
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Classes & Sections ─────────────────────────────────────
CREATE TABLE class_sections (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    class_name      VARCHAR(20)  NOT NULL,   -- e.g. BSIT
    section         VARCHAR(10)  NOT NULL,   -- e.g. 2A
    course          VARCHAR(20)  NOT NULL,
    year_level      ENUM('1st Year','2nd Year','3rd Year','4th Year') DEFAULT '1st Year',
    adviser_id      INT,
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (adviser_id) REFERENCES faculty(id) ON DELETE SET NULL
);

-- ── Grades ─────────────────────────────────────────────────
CREATE TABLE grades (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    subject_id      INT NOT NULL,
    class_id        INT NOT NULL,
    grade           DECIMAL(5,2),
    school_year     VARCHAR(20) DEFAULT '2023-2024',
    semester        ENUM('1st','2nd','Summer') DEFAULT '1st',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id)  REFERENCES students(id)       ON DELETE CASCADE,
    FOREIGN KEY (subject_id)  REFERENCES subjects(id)       ON DELETE CASCADE,
    FOREIGN KEY (class_id)    REFERENCES class_sections(id) ON DELETE CASCADE
);

-- ============================================================
--  SEED DATA
-- ============================================================

-- Admin user  (password = "admin123"  →  bcrypt hash)
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Departments
INSERT INTO departments (dept_code, dept_name, chairperson) VALUES
('BSIT',   'Bachelor of Science in Information Technology', 'Prof. Alvin Santos'),
('BSA',    'Bachelor of Science in Accountancy',            'Prof. Rochelle Tan'),
('BEED',   'Bachelor of Elementary Education',              'Prof. Liza Hernandez'),
('BSHM',   'Bachelor of Science in Hospitality Management', 'Prof. Mark Dionisio'),
('BSCRIM', 'Bachelor of Science in Criminology',            'Prof. Michael Ramos'),
('BSBA',   'Bachelor of Science in Business Administration','Prof. Carlo Reyes');

-- Faculty
INSERT INTO faculty (faculty_id, first_name, last_name, email, department_id, position) VALUES
('F0001', 'John Michael', 'Cruz',       'jm.cruz@esti.edu',      1, 'Instructor'),
('F0002', 'Mary Ann',     'Dela Torre', 'ma.delatorre@esti.edu', 1, 'Instructor'),
('F0003', 'Alvin',        'Santos',     'a.santos@esti.edu',     1, 'Assistant Professor'),
('F0004', 'Rochelle',     'Tan',        'r.tan@esti.edu',        2, 'Assistant Professor'),
('F0005', 'Liza',         'Hernandez',  'l.hernandez@esti.edu',  3, 'Assistant Professor'),
('F0006', 'Carlo',        'Reyes',      'c.reyes@esti.edu',      2, 'Instructor'),
('F0007', 'Grace',        'Padilla',    'g.padilla@esti.edu',    3, 'Instructor');

-- Subjects
INSERT INTO subjects (subject_code, description, units, type) VALUES
('IT201',   'Data Structures and Algorithms',     3, 'Major'),
('IT202',   'Database Management Systems',        3, 'Major'),
('IT203',   'Web Systems and Technologies',       3, 'Major'),
('IT204',   'Information Assurance and Security', 3, 'Major'),
('GE202',   'Purposive Communication',            3, 'GE'),
('PE204',   'Physical Fitness and Health',        2, 'PE'),
('MATH201', 'Discrete Mathematics',               3, 'Major'),
('IT205',   'Object-Oriented Programming',        3, 'Major');

-- Students
INSERT INTO students (student_id, first_name, last_name, email, course, year_level) VALUES
('20241001', 'Juan',    'Dela Cruz',  'juan.dc@esti.edu',      'BSIT', '2nd Year'),
('20241002', 'Maria',   'Reyes',      'maria.r@esti.edu',      'BSA',  '1st Year'),
('20241003', 'Ana',     'Santos',     'ana.s@esti.edu',        'BEED', '3rd Year'),
('20241004', 'Paolo',   'Garcia',     'paolo.g@esti.edu',      'BSIT', '2nd Year'),
('20241005', 'Kyle',    'Lopez',      'kyle.l@esti.edu',       'BSA',  '1st Year'),
('20241006', 'Danielle','Cruz',       'danielle.c@esti.edu',   'BSIT', '2nd Year'),
('20241007', 'James',   'Villanueva', 'james.v@esti.edu',      'BSA',  '3rd Year'),
('20241008', 'Andrea',  'Torres',     'andrea.t@esti.edu',     'BEED', '1st Year');

-- Classes
INSERT INTO class_sections (class_name, section, course, year_level, adviser_id) VALUES
('BSIT', '2A', 'BSIT', '2nd Year', 1),
('BSIT', '2B', 'BSIT', '2nd Year', 2),
('BSA',  '1A', 'BSA',  '1st Year', 6),
('BEED', '3A', 'BEED', '3rd Year', 5),
('BSIT', '3A', 'BSIT', '3rd Year', 3),
('BSA',  '2A', 'BSA',  '2nd Year', 4),
('BEED', '1A', 'BEED', '1st Year', 7);