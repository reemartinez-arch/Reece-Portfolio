
<?php
session_start();

$_SESSION['username'] = "Marya";
$_SESSION['course'] = "BSIT";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Destroying Sessions</title>
</head>
<body>

<h2>BEFORE DESTROYING THE SESSION</h2>

<?php
echo "Username: " . $_SESSION['username'] . "<br>";
echo "Course: " . $_SESSION['course'] . "<br><br>";

session_unset();
session_destroy();

echo "<h2>AFTER DESTROYING THE SESSION</h2>";
echo "Session has been destroyed.";
?>

</body>
</html>
