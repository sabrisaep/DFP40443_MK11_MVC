<?php
/**
 * CORE: View Class
 * Bertanggungjawab untuk menguruskan paparan (UI) sistem. | Responsible for managing the system's display (UI).
 * Dalam konsep MVC, View tidak memproses logik perniagaan, sebaliknya hanya memaparkan data. | In the MVC concept, the View does not process business logic, but only displays data.
 */
namespace App\Core;

class View
{
    /**
     * Merender fail paparan dengan data yang diberikan. | Renders the view file with given data.
     * 
     * @param string $viewName Nama fail paparan (tanpa .php) | View file name (without .php)
     * @param array $data Data yang ingin dihantar ke paparan | Data to be sent to the view
     * @param string $menu Status menu aktif untuk navigasi | Active menu status for navigation
     */
    public static function render($viewName, $data = [], $menu = "utama")
    {
        /**
         * extract() menukar kunci array menjadi nama pembolehubah. | extract() converts array keys into variable names.
         * Contoh: ['data' => $val] akan menjadi pembolehubah $data di dalam fail view. | Example: ['data' => $val] will become variable $data inside the view file.
         */
        extract($data);
        
        // Menetapkan path fail paparan yang spesifik untuk dimasukkan ke dalam layout | Setting the specific view file path to be included in the layout
        $view = "views/" . $viewName . ".php";
        
        /**
         * Memanggil layout utama. Di dalam layout.php, fail $view di atas akan di-'include'. | Calling the main layout. In layout.php, the $view file above will be 'included'.
         */
        include ROOT_PATH . "views/layout.php";
    }
}