<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$config = [
    'title' => 'Services',
    'description' => 'Create and organize the services featured on your portfolio.',
    'table' => 'services',
    'self' => 'manage_services.php',
    'primary_column' => 'service_title',
    'fields' => [
        'service_title' => ['label' => 'Service title', 'type' => 'text', 'required' => true],
        'icon_name' => ['label' => 'Icon key', 'type' => 'text', 'help' => 'Use code, spark, or database for the built-in icons.'],
        'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 4],
    ],
    'list_columns' => ['icon_name' => 'Icon', 'description' => 'Description'],
];
require __DIR__ . '/../includes/admin_crud_view.php';
