<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$config = [
    'title' => 'Certifications',
    'description' => 'Keep your certifications and credential verification links current.',
    'table' => 'certifications',
    'self' => 'manage_certifications.php',
    'primary_column' => 'cert_title',
    'fields' => [
        'cert_title' => ['label' => 'Certification title', 'type' => 'text', 'required' => true],
        'issuer' => ['label' => 'Issuer', 'type' => 'text'],
        'date_issued' => ['label' => 'Date issued', 'type' => 'text', 'help' => 'Example: 2025 or March 2025'],
        'credential_url' => ['label' => 'Credential URL', 'type' => 'url'],
    ],
    'list_columns' => ['issuer' => 'Issuer', 'date_issued' => 'Date'],
];
require __DIR__ . '/../includes/admin_crud_view.php';
