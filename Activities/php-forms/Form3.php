<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["full_name"]);
    $email = htmlspecialchars($_POST["email"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $course = htmlspecialchars($_POST["course"]);

    echo "<h3>Registration Details</h3>";
    echo "Full Name: " . $name . "<br>";
    echo "Email Address: " . $email . "<br>";
    echo "Gender: " . $gender . "<br>";
    echo "Course: " . $course . "<br>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Form 3</title></head>
<body>
    <form method="POST">
        Full Name: <input type="text" name="full_name" required><br><br>
        Email Address: <input type="email" name="email" required><br><br>
        Password (demo only — never enter a real password): <input type="password" name="password" autocomplete="new-password" required><br><br>
        Gender:
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female
        <input type="radio" name="gender" value="Prefer not to say"> Prefer not to say
        <br><br>
        Course:
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="BS Information Technology">BS Information Technology</option>
            <option value="BS Computer Science">BS Computer Science</option>
            <option value="BS Information Systems">BS Information Systems</option>
        </select>
        <br><br>
        <input type="submit" value="Register">
    </form>
</body>
</html>
