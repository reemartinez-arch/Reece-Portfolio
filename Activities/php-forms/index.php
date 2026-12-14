<?php
$activityTitle = 'PHP Forms';
$activityDescription = 'Six PHP form exercises covering POST and GET submissions, registration fields, feedback, checkboxes, and input validation.';
$activityFiles = [
    ['path' => 'Form1.php', 'label' => 'POST a student name'],
    ['path' => 'Form2.php', 'label' => 'Search with a GET form'],
    ['path' => 'Form3.php', 'label' => 'Registration form'],
    ['path' => 'Form4.php', 'label' => 'Course feedback form'],
    ['path' => 'Form5.php', 'label' => 'Select programming interests'],
    ['path' => 'Form6.php', 'label' => 'Validate a required name'],
];
require dirname(__DIR__) . '/activity-launcher.php';
