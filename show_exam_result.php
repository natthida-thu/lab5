<?php
require("connect_db.php");

$course_code = $_GET["course_code"] ?? "";

if (empty($course_code)) {
    echo "Course code is required.";
    exit();
}

// ใช้ prepared statement เพื่อป้องกัน SQL Injection
$stmt = $conn->prepare("SELECT * FROM course WHERE course_code = ?");
$stmt->bind_param("s", $course_code);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();

if (!$course) {
    echo "Course not found.";
    exit();
}

// ดึงข้อมูลผลสอบของนักเรียนในรายวิชานี้
$stmt2 = $conn->prepare("
    SELECT E.*, S.student_name 
    FROM exam_results AS E
    INNER JOIN students AS S ON E.student_code = S.student_code
    WHERE E.course_code = ?
");
$stmt2->bind_param("s", $course_code);
$stmt2->execute();
$result2 = $stmt2->get_result();

echo "<center>";
echo "<h1>Exam Result: " . htmlspecialchars($course["course_name"]) . "</h1>";
echo "<table border='1' width='40%'>";
echo "<tr><th>Student Code</th><th>Student Name</th><th>Point</th></tr>";

while ($row = $result2->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row["student_code"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["student_name"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["point"]) . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "</center>";

// ปิด statement และ connection
$stmt->close();
$stmt2->close();
$conn->close();
?>