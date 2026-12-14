
<?php
$cookie_name = "student";
$cookie_value = "Johnyy";

setcookie($cookie_name, $cookie_value, time() + 3600, "/");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Creating Cookies</title>
</head>
<body>

<h2>PHP Cookies</h2>

<?php
if (isset($_COOKIE[$cookie_name])) {
    echo "Cookie Name: " . $cookie_name . "<br>";
    echo "Cookie Value: " . $_COOKIE[$cookie_name];
} else {
    echo "Cookie has been created. Refresh the page.";
}
?>

</body>
</html>
