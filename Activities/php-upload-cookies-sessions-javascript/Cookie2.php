
<?php
$cookie_name = "username";
$cookie_value = "Maria";

if (!isset($_COOKIE[$cookie_name])) {
    setcookie($cookie_name, $cookie_value, time() + 3600, "/");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deleting Cookies</title>
</head>
<body>

<h2>PHP Cookie Deletion</h2>

<?php
if (isset($_COOKIE[$cookie_name])) {

    echo "Cookie Value: " . $_COOKIE[$cookie_name] . "<br><br>";

    setcookie($cookie_name, "", time() - 3600, "/");

    echo "Cookie has been deleted.";

} else {
    echo "Cookie does not exist. It has been deleted.";
}
?>

</body>
</html>
