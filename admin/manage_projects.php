<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$config = [
    'title' => 'Projects',
    'description' => 'Curate your featured projects, technology stacks, and project links.',
    'table' => 'projects',
    'self' => 'manage_projects.php',
    'primary_column' => 'project_title',
    'fields' => [
        'project_title' => ['label' => 'Project title', 'type' => 'text', 'required' => true],
        'tech_stack' => ['label' => 'Tech stack', 'type' => 'text', 'help' => 'Separate technologies with a middle dot (·).'],
        'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 4],
        'project_link' => ['label' => 'Project URL', 'type' => 'url', 'help' => 'Use a complete https:// or http:// URL.'],
        'image_url' => ['label' => 'Image URL or filename', 'type' => 'text', 'help' => 'Use an https:// image URL or a filename in assets/images/.'],
    ],
    'list_columns' => ['tech_stack' => 'Tech stack', 'project_link' => 'Project link'],
];
require __DIR__ . '/../includes/admin_crud_view.php';
