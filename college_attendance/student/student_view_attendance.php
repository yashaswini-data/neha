<?php
require_once '../lib/database.php';
require_once '../lib/session_check.php';
require_role('student');

$db = new Database();
$conn = $db->getConnection();
$student_id = $_SESSION['student_id'];

$query = "
    SELECT 
        c.course_name,
        COUNT(a.id) AS total_classes,
        SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) AS presents,
        ROUND((SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) AS percentage
    FROM courses c
    JOIN enrollments e ON e.course_id = c.id
    LEFT JOIN attendance a ON a.course_id = c.id AND a.student_id = e.student_id
    WHERE e.student_id = $student_id
    GROUP BY c.id, c.course_name
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Summary</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard">
    <h2>Attendance Summary</h2>
    <div class="table-container">
        <table border="1">
            <tr>
                <th>Course Name</th>
                <th>Total Classes</th>
                <th>Presents</th>
                <th>Attendance %</th>
            </tr>

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['course_name']; ?></td>
                        <td><?= $row['total_classes']; ?></td>
                        <td><?= $row['presents']; ?></td>
                        <td><?= $row['percentage'] ?: 0; ?>%</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No attendance records found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
    <br>
    <a href="student_dashboard.php" class="btn">Back to Dashboard</a>
</body>
</html>
