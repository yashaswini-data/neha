<?php
require_once '../lib/database.php';
require_once '../lib/session_check.php';
require_role('student');

$db = new Database();
$conn = $db->getConnection();
$student_id = $_SESSION['student_id'];

$courses = $conn->query("
    SELECT c.id, c.course_name
    FROM courses c
    JOIN enrollments e ON e.course_id = c.id
    WHERE e.student_id = $student_id
");

$attendance = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $course_id = intval($_POST['course_id']);
    $attendance = $conn->query("
        SELECT a.attendance_date, a.status
        FROM attendance a
        WHERE a.student_id = $student_id AND a.course_id = $course_id
        ORDER BY a.attendance_date DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detailed Attendance</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard">
    <h2>Detailed Attendance History</h2>

    <form method="POST" class="table-container">
        <table>
            <tr>
                <td><strong>Select Course:</strong></td>
                <td>
                    <select name="course_id" required>
                        <option value="">-- Select Course --</option>
                        <?php while ($row = $courses->fetch_assoc()): ?>
                            <option value="<?= $row['id']; ?>"
                                <?= isset($course_id) && $course_id == $row['id'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['course_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td><button type="submit" class="btn">View</button></td>
            </tr>
        </table>
    </form>

    <div class="table-container">
        <table border="1">
            <tr>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <?php if ($attendance instanceof mysqli_result && $attendance->num_rows > 0): ?>
                <?php while ($row = $attendance->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['attendance_date']; ?></td>
                        <td><?= ($row['status'] === 'P') ? 'Present' : 'Absent'; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <tr><td colspan="2">No records found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <a href="dashboard.php" class="btn">Back</a>
</body>
</html>
