<?php
include "connection.php";
$Commentphp = "SELECT name,course_id FROM teachers";
$nateja = $connection->query($Commentphp);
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
            <th>course_id</th>
        </tr>
        <?php
        while($row = $nateja->fetch_assoc()){
            echo"<tr>
                  <td class='py-2 px-4 border'>{$row['name']}</td>
                  <td class='py-2 px-4 border'>{$row['course_id']}</td>
                </tr>
            ";
        }
        ?>
    </table>
</body>
</html>