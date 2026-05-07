<?php
/**
 * Database configuration placeholder for future backend integration.
 * Update credentials and use in data access layers when moving from demo to production.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'enval_dealership');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Future PDO bootstrap example:
 * $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
 * $pdo = new PDO($dsn, DB_USER, DB_PASS, [
 *     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
 *     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
 * ]);
 */
