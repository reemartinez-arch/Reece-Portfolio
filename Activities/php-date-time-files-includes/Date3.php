<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Problem 3 - Specific Date and Time</title></head>
<body>
    
    <?php
    // August 12, 2024 at 11:14:54 AM
    $d = mktime(11, 14, 54, 8, 12, 2024);
    echo "Created date is " . date("Y-m-d H:i:s", $d);
    ?>
</body>
</html>
