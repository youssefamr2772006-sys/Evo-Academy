<?php
require_once 'main.php';

function getUserCourses($user_id) {
    global $conn;
    
    $sql = "SELECT c.*, e.progress_percentage, e.status 
            FROM enrollments e 
            JOIN courses c ON e.course_id = c.id 
            WHERE e.user_id = ? 
            ORDER BY e.enrollment_date DESC";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $courses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }
    
    return $courses;
}

function enrollUserInCourse($user_id, $course_id) {
    global $conn;
    
    $sql = "INSERT INTO enrollments (user_id, course_id) VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE status = 'enrolled'";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $course_id);
    
    return mysqli_stmt_execute($stmt);
}

function updateUserProgress($enrollment_id, $session_id, $completed = true) {
    global $conn;
    
    if ($completed) {
        $sql = "INSERT INTO user_progress (enrollment_id, session_id, completed, completed_at) 
                VALUES (?, ?, TRUE, NOW()) 
                ON DUPLICATE KEY UPDATE completed = TRUE, completed_at = NOW()";
    } else {
        $sql = "UPDATE user_progress SET completed = FALSE WHERE enrollment_id = ? AND session_id = ?";
    }
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $enrollment_id, $session_id);
    mysqli_stmt_execute($stmt);
    
    updateEnrollmentProgress($enrollment_id);
    
    return true;
}

function updateEnrollmentProgress($enrollment_id) {
    global $conn;
    
    $sql = "UPDATE enrollments e 
            SET progress_percentage = (
                SELECT COUNT(up.id) * 100 / COUNT(cs.id)
                FROM course_sessions cs
                LEFT JOIN user_progress up ON cs.id = up.session_id AND up.enrollment_id = e.id AND up.completed = TRUE
                WHERE cs.course_id = e.course_id
            )
            WHERE e.id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $enrollment_id);
    return mysqli_stmt_execute($stmt);
}
?>