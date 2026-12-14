<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Problem 6 - Read a Text File</title></head>
<body>
    
    <?php
    $file = fopen("students.txt", "r");

    if ($file) {
        $fileSize = filesize("students.txt");
        if ($fileSize > 0) {
            echo nl2br(htmlspecialchars(fread($file, $fileSize)));
        }
        fclose($file);
    } else {
        echo "Unable to open students.txt.";
    }
    ?>
</body>
</html>
