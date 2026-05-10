CREATE DATABASE IF NOT EXISTS evo_academy 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE evo_academy;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    country VARCHAR(50),
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    duration_hours INT,
    difficulty ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    price DECIMAL(10,2) DEFAULT 0.00,
    instructor_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS course_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    session_number INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    video_id VARCHAR(100),
    duration_minutes INT,
    session_order INT,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_session (course_id, session_number)
);

CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress_percentage INT DEFAULT 0,
    last_session_completed INT DEFAULT 0,
    completion_date TIMESTAMP NULL,
    status ENUM('enrolled', 'completed', 'dropped') DEFAULT 'enrolled',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id)
);

CREATE TABLE IF NOT EXISTS user_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    session_id INT NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    completed_at TIMESTAMP NULL,
    time_spent_minutes INT DEFAULT 0,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES course_sessions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (enrollment_id, session_id)
);

INSERT INTO users (email, password, first_name, last_name) 
VALUES ('admin@evoacademy.com', '$2y$10$YourHashedPasswordHere', 'Admin', 'User');

INSERT INTO courses (title, description, category, duration_hours, difficulty, price) VALUES
('Web Development', 'Learn the fundamentals of web development including HTML, CSS, and JavaScript.', 'Programming', 40, 'beginner', 0.00),
('Data Science', 'Dive into data analysis, visualization, and machine learning techniques.', 'Data Science', 60, 'intermediate', 0.00),
('Digital Marketing', 'Master the art of online marketing, SEO, and social media strategies.', 'Marketing', 30, 'beginner', 0.00);

INSERT INTO course_sessions (course_id, session_number, title, video_id, duration_minutes, session_order) VALUES
(1, 1, 'Introduction to Web Development', 'dQw4w9WgXcQ', 45, 1),
(1, 2, 'HTML Fundamentals', 'G_sBOOUb8Xo', 60, 2),
(1, 3, 'CSS Styling', 'abc123def', 55, 3),
(1, 4, 'JavaScript Basics', 'xyz789uvw', 70, 4);