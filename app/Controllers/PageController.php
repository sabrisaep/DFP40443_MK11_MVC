<?php
/**
 * CONTROLLER: PageController Class
 * Bertindak sebagai perantara antara Model dan View. | Acts as an intermediary between Model and View. 
 * Ia menerima input pengguna melalui URL/Borang, memproses logik melalui Model, | It receives user input via URL/Form, processes logic via Model, 
 * dan menentukan paparan (View) mana yang perlu ditunjukkan. | and determines which display (View) should be shown.
 */
namespace App\Controllers;

use App\Models\Product;
use App\Core\View;

class PageController
{
    /**
     * Menguruskan paparan Halaman Utama. | Manages the Home Page display.
     */
    public function utama($menu = 'utama')
    {
        // Meminta data semua produk daripada Model (Product::all()) | Request all product data from the Model (Product::all()) 
        // dan menghantarnya ke fail View 'utama'. | and send it to the 'utama' View file.
        View::render('utama', ['data' => Product::all()], $menu);
    }

    /**
     * Menguruskan paparan Borang Tempahan dan mengesan jika ada penghantaran data (POST). | Manages the Booking Form display and detects if there is a data submission (POST).
     */
    public function tempah($menu = 'tempah')
    {
        // Semak jika permohonan adalah jenis POST (pengguna klik butang Teruskan). | Check if the request is POST (user clicked the Continue button).
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $this->prosesTempahan();
            return;
        }
        // Jika permohonan biasa (GET), paparkan borang tempahan. | If it's a normal request (GET), display the booking form.
        View::render('tempah', ['data' => Product::all()], $menu);
    }

    /**
     * Logik pemprosesan tempahan. | Booking processing logic.
     * Bahagian ini menguruskan pengesahan data, pengiraan harga melalui Model, | This section manages data validation, price calculation via Model,
     * dan penyimpanan maklumat ke dalam Session. | and storing information in the Session.
     */
    private function prosesTempahan()
    {
        // Mengambil dan membersihkan input nama pelanggan. | Retrieve and sanitize customer name input.
        $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
        if (empty($nama_pelanggan)) $nama_pelanggan = 'Pelanggan';
        $nama_pelanggan = htmlspecialchars($nama_pelanggan);

        // Memanggil logik perniagaan daripada Model (Product) untuk melakukan pengiraan. | Call business logic from the Model (Product) to perform calculations.
        // Ini mengikuti prinsip 'Fat Model, Skinny Controller'. | This follows the 'Fat Model, Skinny Controller' principle.
        $orderResults = Product::calculateOrder($_POST['tempahan'] ?? []);

        // Jika tiada item yang dipilih (kuantiti 0), beri amaran kepada pengguna. | If no items are selected (quantity 0), warn the user.
        if (empty($orderResults['items'])) {
            echo "<script>alert('Sila pilih sekurang-kurangnya satu jenis biskut sebelum meneruskan tempahan.'); window.location.href='" . BASE_URL . "index.php?menu=tempah';</script>";
            exit;
        }

        // Menyimpan data tempahan yang telah diproses ke dalam SESSION. | Store processed booking data into the SESSION.
        // Ini membolehkan data dicapai di halaman lain (Invois) tanpa perlu simpan ke database buat masa ini. | This allows data to be accessed on other pages (Invoice) without needing to save to the database for now.
        $_SESSION['invois_data'] = [
            'no_invois' => 'INV-' . rand(10000, 99999),
            'nama_pelanggan' => $nama_pelanggan,
            'tarikh' => date("d/m/Y"),
            'items' => $orderResults['items'],
            'jumlah_besar' => $orderResults['total']
        ];

        // Selepas proses selesai, arahkan (redirect) pengguna ke halaman Invois. | After processing is complete, redirect the user to the Invoice page.
        header("Location: " . BASE_URL . "index.php?menu=invois");
    }

    /**
     * Memaparkan halaman Invois. | Displays the Invoice page.
     */
    public function invois($menu = 'invois')
    {
        // Jika pengguna cuba akses halaman invois tanpa membuat tempahan dahulu. | If the user tries to access the invoice page without making a booking first.
        if (!isset($_SESSION['invois_data'])) {
            echo "<script>alert('Invois belum ada kerana belum ada tempahan.'); window.location.href='" . BASE_URL . "index.php?menu=tempah';</script>";
            exit;
        }
        // Paparkan View invois dengan data daripada session. | Display the invoice View with data from the session.
        View::render('invois', ['invois' => $_SESSION['invois_data']], $menu);
    }

    /**
     * Menguruskan ralat 404 jika pengguna cuba akses menu yang tidak wujud. | Handles 404 errors if a user tries to access a menu that does not exist.
     */
    public function notFound($menu = '404')
    {
        http_response_code(404);
        View::render('404', [], $menu);
    }
}
