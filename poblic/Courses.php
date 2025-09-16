<?php
include "connection.php";
$query = "SELECT course_id , title from courses";
$Nateja = $connection->query($query);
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
            <th>ID</th>
            <th>TITLE</th>
        </tr>
        <?php
        while($row = $Nateja->fetch_assoc()){
            echo"<tr>
                  <td class='py-2 px-4 border'>{$row['course_id']}</td>
                  <td class='py-2 px-4 border'>{$row['title']}</td>
                </tr>
            ";
        }
        ?>
    </table>
</body>
</html>