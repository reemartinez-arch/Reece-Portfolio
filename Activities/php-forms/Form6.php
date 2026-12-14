<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["full_name"] ?? "");

    if ($name == "") {
        echo "Please enter your name.";
    } else {
        echo "Welcome, " . htmlspecialchars($name) . "!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Form 6</title></head>
<body>
    <form method="POST">
        Full Name: <input type="text" name="full_name" required>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
