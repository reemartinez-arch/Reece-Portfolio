<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Problem 7 - Write to a Text File</title></head>
<body>
    
    <?php
    $file = fopen("names.txt", "w");

    if ($file) {
        fwrite($file, "John Dave" . PHP_EOL);
        fwrite($file, "Jane Dee" . PHP_EOL);
        fclose($file);
        echo "Names have been written to names.txt.";
    } else {
        echo "Unable to open names.txt.";
    }
    ?>
</body>
</html>
