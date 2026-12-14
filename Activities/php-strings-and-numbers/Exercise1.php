<?php
$sentence = " Welcome to PHP Programming! ";
$trimmedSentence = trim($sentence);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 1: String Manipulation</title>
</head>
<body>
    <h1>Exercise 1: String Manipulation</h1>
    Original: <?php echo $sentence; ?><br>
    Trimmed: <?php echo $trimmedSentence; ?><br>
    Uppercase: <?php echo strtoupper($trimmedSentence); ?><br>
    Lowercase: <?php echo strtolower($trimmedSentence); ?><br>
    Word Count: <?php echo str_word_count($trimmedSentence); ?>
</body>
</html>
