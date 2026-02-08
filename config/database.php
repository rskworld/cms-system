<?php
/**
 * Content Management System - Database Connection
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */

require_once __DIR__ . '/config.php';

$db_host = 'sql8.freesqldatabase.com';
$db_name = 'sql8816516';
$db_user = 'sql8816516';
$db_pass = 'X1THc3pMI8';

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
