<?php
/**
 * Database configuration and connection helper.
 *
 * InfinityFree setup: after creating your MySQL database in the
 * client area (Databases > MySQL Databases), open this file directly
 * in InfinityFree's File Manager (NOT in your GitHub repo) and replace
 * the four values below with the exact ones shown in your panel:
 *
 *   DB_HOST -> looks like "sqlXXX.epizy.com" or "sqlXXX.infinityfree.com"
 *              (NOT "localhost" - InfinityFree databases run on a
 *              separate server from your website files)
 *   DB_NAME -> looks like "epiz_XXXXXXXX_cafedb" (InfinityFree adds the
 *              "epiz_XXXXXXXX_" prefix automatically, you can't remove it)
 *   DB_USER -> looks like "epiz_XXXXXXXX_cafeuser" (same prefix rule)
 *   DB_PASS -> the password you set when creating the database
 *
 * Keep this file's real values OUT of GitHub - only put them directly
 * on the live server via File Manager. Commit placeholder values here.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'cafe_db');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Opens (and returns) a PDO connection to the café database.
 *
 * Uses prepared statements with real parameter binding (EMULATE_PREPARES
 * is off) so all queries built with placeholders are safe from SQL
 * injection. Throws a PDOException on failure, which every caller in
 * this project wraps in a try/catch so database errors never leak raw
 * connection details to the visitor.
 */
function getDbConnection(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // throw exceptions instead of silent failures
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // return rows as associative arrays
        PDO::ATTR_EMULATE_PREPARES => false,               // use real prepared statements, not PHP-emulated ones
    ];

    return new PDO($dsn, DB_USER, DB_PASS, $options);
}
