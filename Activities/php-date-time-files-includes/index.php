<?php
$activityTitle = 'PHP Dates, Files & Includes';
$activityDescription = 'PHP exercises for date and time formatting, reading and writing text files, and including reusable page content.';
$activityFiles = [
    ['path' => 'Date1.php', 'label' => 'Current date formats'],
    ['path' => 'Date2.php', 'label' => 'Current time'],
    ['path' => 'Date3.php', 'label' => 'Specific date and time'],
    ['path' => 'Include1.php', 'label' => 'Including a shared footer'],
    ['path' => 'Include2.php', 'label' => 'Requiring an optional file'],
    ['path' => 'File1.php', 'label' => 'Reading a text file'],
    ['path' => 'File2.php', 'label' => 'Writing a text file'],
    ['path' => 'File3.php', 'label' => 'Appending to a text file'],
];
require dirname(__DIR__) . '/activity-launcher.php';
