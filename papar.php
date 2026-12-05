<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Pelajar</title>
</head>

<body>

<h2>BIODATA PELAJAR</h2>

<?php

    echo "Name: " . $_SESSION["nama"] . "<br>";
    echo "Matric Number: " . $_SESSION["matrik"] . "<br>";
    echo "Course: " . $_SESSION["kursus"] . "<br>";
    echo "Semester: " . $_SESSION["semester"] . "<br>";

    ?>

</body>
</html>