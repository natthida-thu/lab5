<?php
require("connect_db.php");
?>
<center>
    <form action="save_add_course.php" method="post">
        <table border="1" width="40%">
            <tr>
                <td>Course Code:</td>
                <td><input type="text" name="course_code" required /></td>
            </tr>
            <tr>
                <td>Course Name:</td>
                <td><input type="text" name="course_name" required /></td>
            </tr>
            <tr>
                <td>Credit:</td>
                <td><input type="number" name="credit" min="1" max="10" required /></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Submit" />
                </td>
            </tr>
        </table>
    </form>
</center>
