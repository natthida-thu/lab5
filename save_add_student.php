<?php
require("connect_db.php");

// รับค่าจากฟอร์ม
$student_code = $_POST["student_code"];
$student_name = $_POST["student_name"];
$gender = $_POST["gender"]; // สมมุติว่า gender เป็น string เช่น "M" หรือ "F"

// ใช้ prepared statement เพื่อป้องกัน SQL Injection
$stmt = $conn->prepare("INSERT INTO students (student_code, student_name, gender) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $student_code, $student_name, $gender);

// execute และ redirect หรือแสดง error
if ($stmt->execute()) {
    header("Location: student_list.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
