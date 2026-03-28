<?php
/**
 * KONFIGURASI SISTEM | SYSTEM CONFIGURATION
 * Fail ini mengandungi tetapan asas dan pemalar (constants) yang digunakan di seluruh aplikasi. | This file contains basic settings and constants used throughout the application.
 */

// Menentukan protokol (http atau https) secara dinamik berdasarkan konfigurasi pelayan | Dynamically determine protocol (http or https) based on server configuration
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";

// Mendapatkan nama host (contoh: localhost) | Get host name (example: localhost)
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Mendapatkan path folder aplikasi untuk membina URL yang dinamik | Get application folder path to build a dynamic URL
$folder = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Mendefinisikan URL asas aplikasi (BASE_URL) | Define application base URL (BASE_URL)
define('BASE_URL', $protocol . $host . $folder . '/');

// Mendefinisikan path fizikal (root directory) pada pelayan untuk kegunaan 'include/require' | Define physical path (root directory) on server for 'include/require' usage
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);

// Mendefinisikan URL untuk folder aset (CSS, JS) dan gambar | Define URL for asset folder (CSS, JS) and images
define('ASSETS_URL', BASE_URL . 'public/');
define('IMG_URL', ASSETS_URL . 'gambar/');

// Maklumat identiti sistem untuk dipaparkan pada tajuk halaman dan footer | System identity information for page title and footer display
define('SITE_NAME', 'Biskut Klasik');
define('SITE_AUTHOR', 'Sabri bin Saep');
define('SITE_YEAR', '2026');

// Menetapkan tahap pelaporan ralat (sangat berguna semasa fasa pembangunan/debugging) | Set error reporting level (very useful during development/debugging phase)
error_reporting(E_ALL);
ini_set('display_errors', 1);
