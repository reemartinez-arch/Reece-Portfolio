<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $interests = $_POST["interests"] ?? [];
    echo "<h3>Your Selected Programming Interests:</h3>";

    if (count($interests) > 0) {
        foreach ($interests as $interest) {
            echo htmlspecialchars($interest) . "<br>";
        }
    } else {
        echo "No interests selected.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Form 5</title></head>
<body>
    <form method="POST">
        Select your programming interests:<br><br>
        <input type="checkbox" name="interests[]" value="PHP"> PHP<br>
        <input type="checkbox" name="interests[]" value="Java"> Java<br>
        <input type="checkbox" name="interests[]" value="Python"> Python<br>
        <input type="checkbox" name="interests[]" value="JavaScript"> JavaScript<br>
        <br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
