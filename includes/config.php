<?php
// Site Configuration
define('SITE_NAME', 'My E-Commerce Store');
define('BASE_URL', 'http://localhost');

// PostgreSQL Database Configuration
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'php-e-commerce');
define('DB_USER', 'postgres');
define('DB_PASS', '19052003');

// Start session
session_start();

// Include database connection
require_once __DIR__ . '/database.php';
?>