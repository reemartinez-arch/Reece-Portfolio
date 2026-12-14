<?php
    // 2. Variables for student information

    // Full Name of the student
    $fullName = "Reece Henri A. Martinez";

    // Course being taken by the student
    $course = "Bachelor of Science in Information Technology";

    // Current year level of the student
    $yearLevel = "3rd Year";

    // Home address of the student
    $address = "Iriga City, Camarines Sur";

    // School currently attended by the student
    $school = "Camarines Sur Polytechnic Colleges";

    // Age of the student
    $age = "Not shared";

    // Average grade of the student
    $averageGrade = "Not shared";

    // Student status - whether currently enrolled as a student
    $studentStatus = "Yes, currently enrolled";


    // 4. Display information using different forms of echo: ECHO, echo, EcHo

    ECHO "Full Name: " . $fullName . "<br>";
    echo "Course: " . $course . "<br>";
    EcHo "Year Level: " . $yearLevel . "<br>";
    echo "Address: " . $address . "<br>";
    ECHO "School: " . $school . "<br>";
    echo "Age: " . $age . "<br>";
    EcHo "Average Grade: " . $averageGrade . "<br>";
    echo "Student Status: " . $studentStatus . "<br><br>";


    // 5. Use print to display the course
    print "My course is: " . $course . "<br><br>";


    // 6. Array containing the names of five classmates, then display the array
    $classmates = array(
        "Classmate 1",
        "Classmate 2",
        "Classmate 3",
        "Classmate 4",
        "Classmate 5");

    echo "My Classmates: <br>";
    foreach ($classmates as $classmate) {
        echo "- " . $classmate . "<br>";
    }
    echo "<br>";


    // 7. Constant for the school name
    define("SCHOOL_NAME", "Camarines Sur Polytechnic Colleges");

    // 8. Display the value of the school name constant
    echo "School Name Constant: " . SCHOOL_NAME . "<br><br>";


    // 9. Array containing three hobbies, then display all three hobbies
    $hobbies = array(
        "Playing Online Games", 
        "Watching Movies",
        "Listening Music");

    echo "My Hobbies: <br>";
    echo "1. " . $hobbies[0] . "<br>";
    echo "2. " . $hobbies[1] . "<br>";
    echo "3. " . $hobbies[2] . "<br><br>";


    // 10. Variable $middleName with initial value, then changed to NULL, displayed with var_dump()
    $middleName = "Arcilla";
    echo "Initial middle name value: " . $middleName . "<br>";

    $middleName = NULL;
    echo "After setting to NULL, var_dump result: ";
    var_dump($middleName);

?>