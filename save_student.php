<?php
require("connect_db.php");

// รับค่าจากฟอร์ม
$student_code_edit = $_POST["student_code_edit"];
$student_code = $_POST["student_code"];
$student_name = $_POST["student_name"];
$gender = $_POST["gender"]; // สมมติว่า gender เป็น string เช่น "M" หรือ "F"

// Prepared statement เพื่อความปลอดภัย
$stmt = $conn->prepare("UPDATE students SET student_code = ?, student_name = ?, gender = ? WHERE student_code = ?");
$stmt->bind_param("ssss", $student_code, $student_name, $gender, $student_code_edit);

// Execute และเช็คผล
if ($stmt->execute()) {
    header("Location: student_list.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
