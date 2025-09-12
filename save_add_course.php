<?php
require("connect_db.php");

// รับค่าจากฟอร์ม
$course_code = $_POST["course_code"];
$course_name = $_POST["course_name"];
$credit = $_POST["credit"];

// ป้องกัน SQL Injection ด้วย prepared statement
$stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, credit) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $course_code, $course_name, $credit);

// ทำการ execute
if ($stmt->execute()) {
    header("Location: course_list.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>