<?php
$activityTitle = 'Personal Profile Website';
$activityDescription = 'A multi-page personal website built with HTML and CSS, with a PHP-powered About page and JavaScript-generated content.';
$activityFiles = [
    ['path' => 'index.html', 'label' => 'Open the profile website'],
    ['path' => 'about.php', 'label' => 'About page with PHP and JavaScript'],
    ['path' => 'contact.html', 'label' => 'Contact page'],
];
require dirname(__DIR__) . '/activity-launcher.php';
