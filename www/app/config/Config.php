<?php

/**
 * Database Configuration
 *
 * Define the constants for the database connection.
 */
define("DB_HOST", "db"); // you can add specified port number ex: localhost:3306
define("DB_USER", $_ENV['MYSQL_USER']);
define("DB_PASS",  $_ENV['MYSQL_PASSWORD']);
define("DB_NAME",  $_ENV['MYSQL_DATABASE']);

/**
 * Base URL Configuration
 *
 * Define the base URL for the application.
 */
define("BASEURL", $_ENV["BASE_URL"]);

/**
 * Environment Configuration
 *
 * Set the environment mode for the application.
 * Possible values: 'development', 'production', etc.
 */
define("ENVIRONMENT", $_ENV['ENVIRONMENT']);

/**
 * Disable Error Reporting on Production
 */
if (ENVIRONMENT === "production") {
    error_reporting(0);
    ini_set("display_errors", "Off");
}

?>
