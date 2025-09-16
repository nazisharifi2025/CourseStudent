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
<body class="h-screen w-full bg-[url('j.jpeg')] bg-no-repeat bg-cover">
<div class=" bg-indigo-900/80 text-white h-full w-full overflow-y-scroll">
    <nav class="w-full h-fit py-6 px-12 flex flex-row justify-between items-center shadow-sm shadow-white">
        <li class=" list-none hover:border-b font-bold font-serif"><a href="student.php">students</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="courses.php">Courses</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="teacher.php">Teacher</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="InnerJoin.php">Inner_Join</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="leftJoin.php">Left_Join</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="righteJoin.php">Righte_Join</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="crossJoin.php">Cross_Join</a></li>
        <li class=" list-none hover:border-b font-bold font-serif"><a href="union.php">Union</a></li>
    </nav>
    <div class="h-[90%] w-full flex justify-center font-serif items-center flex-col ">
        <h1 class=" font-medium text-2xl my-4 ">UNION TEBALE</h1>
    <table class="w-[70%] font-bold">
        <tr>
            <th class='py-2 px-4 border bg-white text-indigo-900'>All Students</th>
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