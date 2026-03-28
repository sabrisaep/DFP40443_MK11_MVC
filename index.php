<?php
/**
 * FRONT CONTROLLER: index.php | FRONT CONTROLLER: index.php
 * Ini adalah pintu masuk utama (entry point) bagi aplikasi ini. | This is the main entry point for this application.
 * Semua permohonan (requests) akan diproses melalui fail ini sebelum dihantar ke Controller yang sesuai. | All requests will be processed through this file before being sent to the appropriate Controller.
 */
session_start();
require_once 'config.php';

/**
 * Simple PSR-4 Autoloader | Simple PSR-4 Autoloader
 * Fungsi ini secara automatik memuatkan fail class apabila dipanggil. | This function automatically loads class files when called.
 * Pelajar tidak perlu lagi menulis 'require' bagi setiap fail class. | Students no longer need to write 'require' for each class file.
 */
spl_autoload_register(function ($class) {
    $prefix = 'App\\'; // Namespace utama aplikasi | Main application namespace
    $base_dir = ROOT_PATH . 'app' . DIRECTORY_SEPARATOR; // Lokasi folder kod sumber | Source code folder location
    
    $len = strlen($prefix); 
    if (strncmp($prefix, $class, $len) !== 0) return;

    // Menukar namespace menjadi path fail (contoh: App\Models\Product -> app/Models/Product.php) | Converting namespace to file path (example: App\Models\Product -> app/Models/Product.php)
    $relative_class = substr($class, $len); 
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative_class) . '.php';
    
    if (file_exists($file)) require $file;
});

use App\Controllers\PageController;

// Mendapatkan parameter 'menu' daripada URL (contoh: index.php?menu=tempah) | Retrieving 'menu' parameter from URL (example: index.php?menu=tempah)
$menu = !empty($_GET['menu']) ? $_GET['menu'] : '';

// Logik tambahan untuk menyokong URL yang lebih bersih (clean URL) jika diakses terus | Additional logic to support clean URLs if accessed directly
if (empty($menu)) {
    $base_folder = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    $path = str_replace($base_folder, '', $request_uri);
    $menu = trim($path, '/');
}

// Menetapkan menu 'utama' sebagai halaman lalai (default) jika tiada menu dinyatakan | Setting 'utama' (main) menu as default if no menu is specified
if (empty($menu)) $menu = 'utama';

// Memulakan Controller utama untuk mengendalikan permintaan | Initializing main Controller to handle requests
$controller = new PageController();

// Router: Menentukan kaedah (method) Controller mana yang perlu dipanggil berdasarkan nilai 'menu' | Router: Determining which Controller method to call based on the 'menu' value
switch ($menu) {
    case 'utama':
        $controller->utama($menu);
        break;
    case 'tempah':
        $controller->tempah($menu);
        break;
    case 'invois':
        $controller->invois($menu);
        break;
    default:
        $controller->notFound();
        break;
}
