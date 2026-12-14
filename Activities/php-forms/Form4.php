<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["student_name"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $feedback = htmlspecialchars($_POST["feedback"]);

    echo "<h3>Feedback Submitted Successfully!</h3>";
    echo "Student Name: " . $name . "<br>";
    echo "Subject: " . $subject . "<br>";
    echo "Feedback: " . nl2br($feedback);
}
?>
<!DOCTYPE html>
<html>
<head><title>Form 4</title></head>
<body>
    <form method="POST">
        Student Name: <input type="text" name="student_name" required><br><br>
        Subject:
        <select name="subject" required>
            <option value="">Select Subject</option>
            <option value="PHP Programming">PHP Programming</option>
            <option value="Web Development">Web Development</option>
            <option value="Database Management">Database Management</option>
        </select>
        <br><br>
        Feedback:<br>
        <textarea name="feedback" rows="5" cols="35" required></textarea>
        <br><br>
        <input type="submit" value="Submit Feedback">
    </form>
</body>
</html>
