<?php
require("connect_db.php");

// รับค่าจากฟอร์ม
$course_code_edit = $_POST["course_code_edit"];
$course_code = $_POST["course_code"];
$course_name = $_POST["course_name"];
$credit = $_POST["credit"];

// ใช้ prepared statement เพื่อความปลอดภัย
$stmt = $conn->prepare("UPDATE courses SET course_code = ?, course_name = ?, credit = ? WHERE course_code = ?");
$stmt->bind_param("ssis", $course_code, $course_name, $credit, $course_code_edit);

// execute และตรวจสอบผลลัพธ์
if ($stmt->execute()) {
    header("Location: course_list.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
