<?php
/**
 * Content Management System - Database Connection (Example)
 * Copy this file to database.php and set your credentials.
 * Author: Molla Samser (Founder - RSK World) | https://rskworld.in
 */
require_once __DIR__ . '/config.php';

$db_host = 'localhost';
$db_name = 'your_database';
$db_user = 'your_username';
$db_pass = 'your_password';

function getDbConnection() {
    global $db_host, $db_name, $db_user, $db_pass;
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Database connection failed. Please run database/schema.sql and set credentials in config/database.php. Contact: help@rskworld.in');
        }
    }
    return $pdo;
}
