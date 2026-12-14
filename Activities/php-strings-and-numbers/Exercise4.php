<?php
$x = 1.9e411;
$y = acos(8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 4: Infinity and NaN</title>
</head>
<body>
    <h1>Exercise 4: Infinity and NaN</h1>
    Is $x infinite? <?php echo is_infinite($x) ? "Yes" : "No"; ?><br>
    Is $y NaN? <?php echo is_nan($y) ? "Yes" : "No"; ?>
</body>
</html>
