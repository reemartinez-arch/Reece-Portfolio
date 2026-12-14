<?php
$envFile = __DIR__ . '/../.env';
$localEnv = [];
if (is_file($envFile)) {
    $localEnv = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($localEnv === false) {
        throw new RuntimeException('Unable to parse the .env file.');
    }
}

$dbHost = getenv('DB_HOST');
$dbHost = $dbHost === false ? ($localEnv['DB_HOST'] ?? 'localhost') : $dbHost;
$dbPort = getenv('DB_PORT');
$dbPort = $dbPort === false ? ($localEnv['DB_PORT'] ?? '3306') : $dbPort;
$dbName = getenv('DB_NAME');
$dbName = $dbName === false ? ($localEnv['DB_NAME'] ?? 'portfolio_db') : $dbName;
$dbUser = getenv('DB_USER');
$dbUser = $dbUser === false ? ($localEnv['DB_USER'] ?? 'root') : $dbUser;
$dbPass = getenv('DB_PASSWORD');
$dbPass = $dbPass === false ? ($localEnv['DB_PASSWORD'] ?? '') : $dbPass;
$dbSslCa = getenv('DB_SSL_CA');
$dbSslCa = $dbSslCa === false ? ($localEnv['DB_SSL_CA'] ?? '') : $dbSslCa;

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

if ($dbSslCa !== '') {
    $pdoOptions[PDO::MYSQL_ATTR_SSL_CA] = $dbSslCa;
    $pdoOptions[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

$pdo = new PDO($dsn, $dbUser, $dbPass, $pdoOptions);
