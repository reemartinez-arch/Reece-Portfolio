<?php
if (isset($_GET["keyword"])) {
    $keyword = htmlspecialchars($_GET["keyword"]);
    echo "You searched for: " . $keyword;
}
?>
<!DOCTYPE html>
<html>
<head><title>Form 2</title></head>
<body>
    <form method="GET">
        Search Keyword: <input type="text" name="keyword" required>
        <input type="submit" value="Search">
    </form>
</body>
</html>
