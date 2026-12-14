<?php
$activityTitle = 'PHP Uploads, Cookies, Sessions & JavaScript';
$activityDescription = 'Small browser exercises for PHP file-upload forms, cookies, sessions, and JavaScript alert, prompt, and confirm dialogs.';
$activityFiles = [
    ['path' => 'Upload1.php', 'label' => 'File upload form demo'],
    ['path' => 'Cookie1.php', 'label' => 'Create and read a cookie'],
    ['path' => 'Cookie2.php', 'label' => 'Delete a cookie'],
    ['path' => 'Session1.php', 'label' => 'Set and read session values'],
    ['path' => 'Session2.php', 'label' => 'Clear session values'],
    ['path' => 'JavaScript1.html', 'label' => 'JavaScript pop-up boxes'],
];
require dirname(__DIR__) . '/activity-launcher.php';
