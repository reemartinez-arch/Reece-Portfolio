<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$config = [
    'title' => 'Skills',
    'description' => 'Add skills and set a proficiency score from 1 to 100.',
    'table' => 'skills',
    'self' => 'manage_skills.php',
    'primary_column' => 'skill_name',
    'fields' => [
        'skill_name' => ['label' => 'Skill name', 'type' => 'text', 'required' => true],
        'category' => ['label' => 'Category', 'type' => 'text'],
        'proficiency' => ['label' => 'Proficiency (1-100)', 'type' => 'number', 'min' => 1, 'max' => 100, 'required' => true],
    ],
    'list_columns' => ['category' => 'Category', 'proficiency' => 'Proficiency'],
];
require __DIR__ . '/../includes/admin_crud_view.php';
