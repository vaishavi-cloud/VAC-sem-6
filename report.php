<?php
$conn = new mysqli("localhost", "root", "vaiuser_07", "student_db");

$student = $_POST['student'];
$subject = $_POST['subject'];

$query = "
SELECT s.name, sub.subject_name,
(a.attended_classes*100/a.total_classes) AS attendance,
(m.test1 + m.test2 + m.assignment) AS marks
FROM Students s
JOIN Attendance a ON s.student_id = a.student_id
JOIN Subjects sub ON sub.subject_id = a.subject_id
JOIN Internal_Marks m ON m.student_id = s.student_id
WHERE s.student_id = $student AND sub.subject_id = $subject
";

$result = $conn->query($query);
$row = $result->fetch_assoc();
?>

<h2>Student Report</h2>
<p>Name: <?php echo $row['name']; ?></p>
<p>Subject: <?php echo $row['subject_name']; ?></p>
<p>Attendance: <?php echo $row['attendance']; ?>%</p>
<p>Marks: <?php echo $row['marks']; ?></p>
