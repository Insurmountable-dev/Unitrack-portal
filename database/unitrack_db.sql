CREATE DATABASE IF NOT EXISTS unitrack_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE unitrack_db;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS programmes (
    programme_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    programme_name VARCHAR(150) NOT NULL,
    programme_code VARCHAR(30) NOT NULL,
    description TEXT NULL,
    duration VARCHAR(50) NOT NULL,
    PRIMARY KEY (programme_id),
    UNIQUE KEY uq_programmes_code (programme_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS students (
    student_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    registration_number VARCHAR(50) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE NULL,
    phone VARCHAR(30) NULL,
    county VARCHAR(100) NULL,
    address VARCHAR(255) NULL,
    programme_id INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (student_id),
    UNIQUE KEY uq_students_registration_number (registration_number),
    UNIQUE KEY uq_students_user_id (user_id),
    KEY idx_students_name (last_name, first_name),
    KEY idx_students_programme_id (programme_id),
    CONSTRAINT fk_students_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_students_programme
        FOREIGN KEY (programme_id) REFERENCES programmes (programme_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enquiries (
    enquiry_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (enquiry_id),
    KEY idx_enquiries_student_id (student_id),
    KEY idx_enquiries_status (status),
    KEY idx_enquiries_created_at (created_at),
    CONSTRAINT fk_enquiries_student
        FOREIGN KEY (student_id) REFERENCES students (student_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
    contact_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (contact_id),
    KEY idx_contact_messages_email (email),
    KEY idx_contact_messages_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO programmes (programme_name, programme_code, description, duration)
VALUES
    ('Bachelor of Science in Computer Science', 'BSC-CS', 'Software development, computing systems and information technology.', '4 years'),
    ('Bachelor of Business Information Technology', 'BBIT', 'Integration of business management and information technology.', '4 years'),
    ('Bachelor of Science in Information Technology', 'BSC-IT', 'Information systems, networks, databases and web technologies.', '4 years'),
    ('Bachelor of Commerce', 'BCOM', 'Accounting, finance, marketing and management studies.', '4 years')
ON DUPLICATE KEY UPDATE
    programme_name = VALUES(programme_name),
    description = VALUES(description),
    duration = VALUES(duration);

INSERT INTO users (email, password, role)
VALUES (
    'admin@unitrack.local',
    '$2y$12$YFWp8jAOFBneiTzRW8w2g.SQPUD0DY400CCvGUOAWYY0/.csoOhRS',
    'admin'
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    role = 'admin';
