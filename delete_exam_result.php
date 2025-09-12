<?php

require("connect_db.php");
if (isset($_GET['id']) && isset($_GET['course_code'])) {
    $id = $_GET['id'];
    $course_code = $_GET['course_code'];

    $stmt = $conn->prepare("DELETE FROM exam_result WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // กลับไปหน้า show ของวิชานั้น
        header("location: show_exam_result.php?course_code=$course_code");
        exit();
    } else {
        echo "Error deleting exam result: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID หรือ Course Code ไม่ถูกต้อง.";
}
?>