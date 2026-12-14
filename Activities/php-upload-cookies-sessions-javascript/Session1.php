
<?php
session_start();

$_SESSION['favcolor'] = "green";
$_SESSION['favanimal'] = "cat";
$_SESSION['username'] = "Johnny";
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Sessions</title>
</head>
<body>

<h2>PHP Sessions</h2>

<?php
echo "Session variables are set.<br><br>";

echo "Username: " . $_SESSION['username'] . "<br>";
echo "Favorite Color: " . $_SESSION['favcolor'] . "<br>";
echo "Favorite Animal: " . $_SESSION['favanimal'];
?>

</body>
</html>
