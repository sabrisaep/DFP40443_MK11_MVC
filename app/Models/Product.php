<?php
/**
 * MODEL: Product Class
 * Menguruskan data berkaitan produk biskut dan pengiraan tempahan. | Manages data related to cookie products and booking calculations.
 * Dalam MVC, Model bertanggungjawab terhadap logik data dan peraturan perniagaan. | In MVC, the Model is responsible for data logic and business rules.
 */
namespace App\Models;

class Product
{
    /**
     * Mengembalikan senarai semua produk yang tersedia. | Returns a list of all available products.
     * Data ini biasanya datang dari pangkalan data, tetapi di sini menggunakan array statik. | This data usually comes from a database, but here it uses a static array.
     * 
     * @return array Senarai produk biskut | List of cookie products
     */
    public static function all()
    {
        return [
            ['id' => 1, 'nama' => 'Kuih Semperit', 'gambar' => 'kuih_semperit.png', 'harga' => ['pek_mini' => 2.00, 'kecil' => 17.00, 'besar' => 34.00]],
            ['id' => 2, 'nama' => 'Biskut Mazola', 'gambar' => 'biskut_mazola.png', 'harga' => ['pek_mini' => 2.00, 'kecil' => 20.00, 'besar' => 40.00]],
            ['id' => 3, 'nama' => 'Buah Pinggang', 'gambar' => 'buah_pinggang.jpg', 'harga' => ['pek_mini' => 2.00, 'kecil' => 22.00, 'besar' => 44.00]],
            ['id' => 4, 'nama' => 'Tart Nanas', 'gambar' => 'tart_nanas.png', 'harga' => ['pek_mini' => 2.00, 'kecil' => 25.00, 'besar' => 50.00]],
        ];
    }

    /**
     * Memproses input tempahan dan mengembalikan data item serta jumlah besar. | Processes booking input and returns item data and grand total.
     * 
     * @param array $tempahanInput Data input dari borang ($_POST['tempahan']) | Form input data ($_POST['tempahan'])
     * @return array Maklumat item yang ditempah dan jumlah harga keseluruhan | Information on booked items and total overall price
     */
    public static function calculateOrder($tempahanInput)
    {
        $products = self::all();
        $items = [];
        $grandTotal = 0;

        // Menggelung setiap produk yang dihantar dari borang tempahan | Looping through each product sent from the booking form
        foreach ($tempahanInput as $id => $saiz_list) {
            /**
             * Mencari maklumat produk berdasarkan ID. | Searching for product information based on ID. 
             * array_filter: Mengambil hanya produk yang mempunyai ID sepadan. | array_filter: Retrieves only products with matching ID.
             * array_values: Menyusun semula index array supaya bermula dari 0. | array_values: Resets array index to start from 0.
             */
            $produk = array_values(array_filter($products, fn($p) => $p['id'] == $id))[0] ?? null;
            
            if ($produk) {
                // Menggelung setiap saiz (pek_mini, kecil, besar) bagi produk tersebut | Looping through each size (pek_mini, small, large) for that product
                foreach ($saiz_list as $saiz => $kuantiti) {
                    $kuantiti = (int)$kuantiti; // Menukar input string kepada integer (nombor bulat) | Converting string input to integer (whole number)
                    
                    // Pastikan kuantiti lebih dari 0 dan saiz tersebut wujud dalam data produk | Ensure quantity is greater than 0 and size exists in product data
                    if ($kuantiti > 0 && isset($produk['harga'][$saiz])) {
                        $harga = $produk['harga'][$saiz];
                        
                        // Memasukkan item ke dalam senarai tempahan yang sah | Inserting item into valid booking list
                        $items[] = [
                            'nama_produk' => $produk['nama'],
                            'saiz' => ucwords(str_replace('_', ' ', $saiz)), // Contoh: 'pek_mini' jadi 'Pek Mini' | Example: 'pek_mini' becomes 'Pek Mini'
                            'harga_seunit' => $harga,
                            'kuantiti' => $kuantiti,
                            'jumlah_harga' => $kuantiti * $harga
                        ];
                        // Menambah jumlah harga item ke jumlah keseluruhan (Grand Total) | Adding item total price to overall total (Grand Total)
                        $grandTotal += ($kuantiti * $harga);
                    }
                }
            }
        }
        // Mengembalikan hasil pemprosesan untuk digunakan oleh Controller | Returning processing results for the Controller to use
        return ['items' => $items, 'total' => $grandTotal];
    }
}