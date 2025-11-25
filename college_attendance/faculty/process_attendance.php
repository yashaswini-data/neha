<?php
require_once '../lib/database.php';
require_once '../lib/session_check.php';
require_role('faculty');

$db = new Database();
$conn = $db->getConnection();
$faculty_id = $_SESSION['faculty_id'];
$faculty_name = $_SESSION['faculty_name'] ?? 'Faculty';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $course_id = intval($_POST['course_id']);
    $attendance_date = date('Y-m-d');

    foreach ($_POST['status'] as $student_id => $status) {
        $student_id = intval($student_id);
        $status = ($status === 'P') ? 'P' : 'A';

        // check if already marked for that date
        $check = $conn->query("
            SELECT id FROM attendance 
            WHERE course_id = $course_id 
              AND student_id = $student_id 
              AND attendance_date = '$attendance_date'
        ");

        if ($check->num_rows == 0) {
            $conn->query("
                INSERT INTO attendance (student_id, course_id, attendance_date, status, marked_by)
                VALUES ($student_id, $course_id, '$attendance_date', '$status', '$faculty_name')
            ");
        }
    }

    echo "<script>alert('Attendance recorded successfully!'); window.location='dashboard.php';</script>";
    exit;
}
?>