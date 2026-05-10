<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'evo_academy';

$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("فشل الاتصال بـ MySQL: " . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS $database 
        CHARACTER SET utf8mb4 
        COLLATE utf8mb4_unicode_ci";
        
if (!mysqli_query($conn, $sql)) {
    die("خطأ في قاعدة البيانات: " . mysqli_error($conn));
}

if (!mysqli_select_db($conn, $database)) {
    die("لا يمكن اختيار قاعدة البيانات: " . mysqli_error($conn));
}

function createTables($conn) {
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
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
        )",
        
        "CREATE TABLE IF NOT EXISTS courses (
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
        )",
        
        "CREATE TABLE IF NOT EXISTS course_sessions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_id INT NOT NULL,
            session_number INT NOT NULL,
            title VARCHAR(200) NOT NULL,
            video_id VARCHAR(100),
            duration_minutes INT,
            session_order INT,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
            UNIQUE KEY unique_session (course_id, session_number)
        )",
        
        "CREATE TABLE IF NOT EXISTS enrollments (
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
        )",
        
        "CREATE TABLE IF NOT EXISTS user_progress (
            id INT AUTO_INCREMENT PRIMARY KEY,
            enrollment_id INT NOT NULL,
            session_id INT NOT NULL,
            completed BOOLEAN DEFAULT FALSE,
            completed_at TIMESTAMP NULL,
            time_spent_minutes INT DEFAULT 0,
            FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
            FOREIGN KEY (session_id) REFERENCES course_sessions(id) ON DELETE CASCADE,
            UNIQUE KEY unique_progress (enrollment_id, session_id)
        )"
    ];
    
    foreach ($tables as $tableSQL) {
        if (!mysqli_query($conn, $tableSQL)) {
            echo "Error creating table: " . mysqli_error($conn) . "<br>";
        }
    }
    
    $checkAdmin = "SELECT id FROM users WHERE email = 'admin@evoacademy.com'";
    $result = mysqli_query($conn, $checkAdmin);
    
    if (mysqli_num_rows($result) == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertAdmin = "INSERT INTO users (email, password, first_name, last_name) 
                    VALUES ('admin@evoacademy.com', '$hashedPassword', 'Admin', 'User')";
        mysqli_query($conn, $insertAdmin);
    }
}

createTables($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 
    if ($email === 'evo@gmail.com' && $password === '1234') {
        $_SESSION['user_email'] = $email;
        $_SESSION['logged_in'] = true;
        
        $checkUser = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $checkUser);
        
        if (mysqli_num_rows($result) == 0) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertUser = "INSERT INTO users (email, password, first_name, last_name) 
                        VALUES ('$email', '$hashedPassword', 'Demo', 'User')";
            mysqli_query($conn, $insertUser);
        }
        
        header('Location: index.html');
        exit();
    } else {
        $sql = "SELECT id, password FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_email'] = $email;
                $_SESSION['logged_in'] = true;
                
                $updateLogin = "UPDATE users SET last_login = NOW() WHERE id = {$row['id']}";
                mysqli_query($conn, $updateLogin);
                
                header('Location: index.html');
                exit();
            }
        }
        
        echo "<script>alert('Invalid credentials!'); window.location.href='login.html';</script>";
        exit();
    }
}

header('Location: login.html');
exit();
?>