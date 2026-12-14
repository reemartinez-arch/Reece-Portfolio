<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$config = [
    'title' => 'Experiences',
    'description' => 'Manage education and experience entries shown in your timeline.',
    'table' => 'experience',
    'self' => 'manage_experience.php',
    'primary_column' => 'role_or_degree',
    'fields' => [
        'role_or_degree' => ['label' => 'Role or degree', 'type' => 'text', 'required' => true],
        'company_or_school' => ['label' => 'Company or school', 'type' => 'text'],
        'date_range' => ['label' => 'Date range', 'type' => 'text', 'help' => 'Example: 2023 - Present'],
        'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 4],
    ],
    'list_columns' => ['company_or_school' => 'Company / School', 'date_range' => 'Dates'],
];
require __DIR__ . '/../includes/admin_crud_view.php';
