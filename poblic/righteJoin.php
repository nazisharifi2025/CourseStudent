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
     <link rel="stylesheet" href="../src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen w-full bg-[url('J.jpeg')] bg-no-repeat bg-cover">
<div class=" bg-indigo-900/80 text-white h-full overflow-y-scroll w-full">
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
        <h1 class=" font-medium text-2xl my-4 ">RIGHTE JOIN TEBALE</h1>
    <table class="w-[70%] font-bold">
        <tr>
            <th class='py-2 px-4 border bg-white text-indigo-900'>Name</th>
            <th class='py-2 px-4 border bg-white text-indigo-900'>title</th>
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