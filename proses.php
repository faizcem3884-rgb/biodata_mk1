<?php
session_start();

    $_SESSION["nama"] = $_POST["nama"];
    $_SESSION["matrik"] = $_POST["matrik"];
    $_SESSION["kursus"] = $_POST["kursus"];
    $_SESSION["semester"] = $_POST["semester"];

    header("Location: papar.php");
    exit();
?>