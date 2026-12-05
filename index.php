<!DOCTYPE html>
<html>
<head>
    <title>Student Biodata</title>
</head>
<body>

    <h1>Student Biodata Form</h1>

    <form action="proses.php" method="POST">

        <label>Name:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Matric Number:</label><br>
        <input type="text" name="matrik" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="kursus" required><br><br>

        <label>Semester:</label><br>
        <input type="number" name="semester" required><br><br>

        <input type="submit" value="simpan">

    </form>

</body>
</html>