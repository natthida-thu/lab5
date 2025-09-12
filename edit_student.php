<?php
require("connect_db.php");

$student_code = $_GET["student_code"] ?? "";

// เตรียมคำสั่ง SQL แบบปลอดภัย
$stmt = $conn->prepare("SELECT * FROM student WHERE student_code = ?");
$stmt->bind_param("s", $student_code);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    echo "<center><h3>Student not found.</h3></center>";
    exit();
}
?>

<center>
    <form action="save_student.php" method="post">
        <table border="1" width="40%">
            <!-- ส่งรหัสเดิมไปเพื่อใช้ใน WHERE -->
            <input type="hidden" name="student_code_edit" value="<?= htmlspecialchars($student_code) ?>" />
            
            <tr>
                <td>Student Code:</td>
                <td><input type="text" name="student_code" value="<?= htmlspecialchars($student["student_code"]) ?>" required /></td>
            </tr>
            <tr>
                <td>Student Name:</td>
                <td><input type="text" name="student_name" value="<?= htmlspecialchars($student["student_name"]) ?>" required /></td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td><input type="text" name="gender" value="<?= htmlspecialchars($student["gender"]) ?>" required /></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Submit" />
                </td>
            </tr>
        </table>
    </form>
</center>

<?php
$stmt->close();
$conn->close();
?>
