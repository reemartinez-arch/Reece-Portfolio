<?php
$a = 100;
$b = 25.75;
$c = "500";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 3: Checking Number Types</title>
</head>
<body>
    <h1>Exercise 3: Checking Number Types</h1>
    Is $a an integer? <?php echo is_int($a) ? "Yes" : "No"; ?><br>
    Is $b a float? <?php echo is_float($b) ? "Yes" : "No"; ?><br>
    Is $c numeric? <?php echo is_numeric($c) ? "Yes" : "No"; ?><br>
    $a + (int)$c = <?php echo $a + (int)$c; ?>
</body>
</html>
