<?php
// Loaded at the top of every page: starts the session, connects to the DB, loads helpers.
session_start();

require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements
        ]
    );
} catch (PDOException $e) {
    die('Could not connect to the database. Check includes/config.php and that MySQL is running.');
}
