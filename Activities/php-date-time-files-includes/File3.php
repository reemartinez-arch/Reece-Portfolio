<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Problem 8 - Append Text to a File</title></head>
<body>
    
    <?php
    $file = fopen("names.txt", "a");

    if ($file) {
        fwrite($file, "Mickey Mouse" . PHP_EOL);
        fwrite($file, "Minnie Mouse" . PHP_EOL);
        fclose($file);
        echo "New names have been appended to names.txt.";
    } else {
        echo "Unable to open names.txt.";
    }
    ?>
</body>
</html>
