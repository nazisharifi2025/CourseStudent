<?php
include "connection.php";
$joinTables = "SELECT Students.name, Courses.title
FROM Students
RIGHT JOIN Enrollments ON Students.student_id = Enrollments.student_id
RIGHT JOIN Courses ON Enrollments.course_id = Courses.course_id";
$nateja = $connection->query($joinTables);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <table>
        <tr>
            <th>Name</th>
            <th>title</th>
        </tr>
        <?php
        while($row = $nateja->fetch_assoc()){
            echo"<tr>
                  <td class='py-2 px-4 border'>{$row['name']}</td>
                  <td class='py-2 px-4 border'>{$row['title']}</td>
                </tr>
            ";
        }
        ?>
    </table>
</body>
</html>