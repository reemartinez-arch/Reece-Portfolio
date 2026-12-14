<?php
$randomNumber = rand(1, 100);
$numbers = [5, 10, -3, 45, 100, 0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 6: Random Numbers and Min/Max</title>
</head>
<body>
    <h1>Exercise 6: Random Numbers and Min/Max</h1>
    Random number: <?php echo $randomNumber; ?><br>
    Minimum: <?php echo min($numbers); ?><br>
    Maximum: <?php echo max($numbers); ?>
</body>
</html>
