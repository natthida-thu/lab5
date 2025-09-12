<?php
require("connect_db.php");
?>
<center>
    <form action="save_add_student.php" method="post">
        <table border="1" width="40%">
            <tr>
                <td>Student Code:</td>
                <td><input type="text" name="student_code" required /></td>
            </tr>
            <tr>
                <td>Student Name:</td>
                <td><input type="text" name="student_name" required /></td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td>
                    <!-- เปลี่ยนเป็น radio หรือ select dropdown ก็ได้ -->
                    <input type="text" name="gender" required placeholder="e.g. M or F" />
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Submit" />
                </td>
            </tr>
        </table>
    </form>
</center>
