<?php
include "connection.php";
$query = "SELECT name AS student_name FROM students UNION ALL SELECT Name AS student_name FROM student2024";
$result = $connection->query($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<!-- npx tailwindcss -i ./src/input.css -o ./src/output.css --watch -->
<body>
        <table>
        <tr>
            <th>All Students</th>
        </tr>
        <?php
        while($row = $result->fetch_assoc()){
            echo"<tr>
                  <td class='py-2 px-4 border'>{$row['student_name']}</td>
                </tr>
            ";
        }
        ?>
    </table>
</body>
</html>