<?php
$city = "Manila";
$country = "Philippines";
$location = $city . ", " . $country;
$countryPosition = strpos($location, "Philippines");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 2: String Concatenation and Search</title>
</head>
<body>
    <h1>Exercise 2: String Concatenation and Search</h1>
    Location: <?php echo $location; ?><br>
    Length: <?php echo strlen($location); ?><br>
    &quot;Philippines&quot; found at position: <?php echo $countryPosition; ?>
</body>
</html>
