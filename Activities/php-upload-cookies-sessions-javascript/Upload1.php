
<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>

<h2>PHP File Upload</h2>

<form method="POST" enctype="multipart/form-data">
    Select File:
    <input type="file" name="myfile" required>
    <br><br>
    <button type="submit" name="upload">Upload</button>
</form>

<?php
if (isset($_POST['upload'])) {
    if (isset($_FILES['myfile']) &&
        $_FILES['myfile']['error'] === 0) {

        echo "<h3>File uploaded successfully!</h3>";

    } else {
        echo "<h3>File upload failed.</h3>";
    }
}
?>

</body>
</html>
