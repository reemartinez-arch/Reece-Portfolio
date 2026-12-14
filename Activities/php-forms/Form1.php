<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["student_name"]);
    echo "Hello, " . $name . "!";
}
?>
<!DOCTYPE html>
<html>
<head><title>Form 1</title></head>
<body>
    <form method="POST">
        Student Name: <input type="text" name="student_name" required>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
