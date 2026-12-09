<?php
$conn = new mysqli("localhost", "root", "vaiuser_07", "student_db");

$report = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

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
                          AND m.subject_id = sub.subject_id
    WHERE s.student_id = $student 
    AND sub.subject_id = $subject
    ";

    $result = $conn->query($query);
    $report = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance System</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

.header {
    padding: 20px;
    color: white;
    font-size: 24px;
}

.container {
    display: flex;
    gap: 30px;
    padding: 40px;
}

.card {
    flex: 1;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 25px;
    border-radius: 15px;
    color: white;
}

.box {
    background: #4facfe;
    padding: 25px;
    border-radius: 10px;
    margin: 10px 0;
    text-align: center;
}

select, button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 8px;
    border: none;
}

button {
    background: #00c6ff;
    color: white;
    cursor: pointer;
}

/* REPORT */
.report {
    margin-top: 20px;
    background: white;
    color: black;
    padding: 15px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="header">
Attendance & Internal Marks Management System
</div>

<div class="container">

<!-- LEFT -->
<div class="card">
<h2>Dashboard</h2>

<div class="box">
<p>83.3%</p>
<span>Attendance</span>
</div>

<div class="box">
<p>25</p>
<span>Internal Marks</span>
</div>
</div>

<!-- RIGHT -->
<div class="card">
<h2>Generate Report</h2>

<form method="POST">

<label>Student</label>
<select name="student">
<?php
$result = $conn->query("SELECT * FROM Students");
while ($row = $result->fetch_assoc()) {
    echo "<option value='{$row['student_id']}'>{$row['name']}</option>";
}
?>
</select>

<label>Subject</label>
<select name="subject">
<?php
$result = $conn->query("SELECT * FROM Subjects");
while ($row = $result->fetch_assoc()) {
    echo "<option value='{$row['subject_id']}'>{$row['subject_name']}</option>";
}
?>
</select>

<button type="submit">Generate</button>

</form>

<!-- REPORT DISPLAY -->
<?php if ($report): ?>
<div class="report">
<h3>Student Report</h3>
<p><b>Name:</b> <?php echo $report['name']; ?></p>
<p><b>Subject:</b> <?php echo $report['subject_name']; ?></p>
<p><b>Attendance:</b> <?php echo $report['attendance']; ?>%</p>
<p><b>Marks:</b> <?php echo $report['marks']; ?></p>
</div>
<?php endif; ?>

</div>

</div>

</body>
</html>