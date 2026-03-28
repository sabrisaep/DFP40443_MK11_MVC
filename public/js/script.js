/**
 * LOGIK PENGIRAAN HARGA AUTOMATIK (CLIENT-SIDE) | AUTOMATIC PRICE CALCULATION LOGIC (CLIENT-SIDE)
 * Skrip ini menguruskan interaksi pengguna pada borang tempahan, | This script manages user interactions on the booking form, 
 * termasuk pengiraan jumlah harga secara "real-time" tanpa perlu memuat semula halaman. | including real-time price calculation without reloading the page.
 */
document.addEventListener('DOMContentLoaded', function() {
    // Mengambil rujukan kepada elemen-elemen penting dalam borang | Retrieving references to important form elements
    const qtyInputs = document.querySelectorAll('.qty-input');
    const totalPriceDisplay = document.getElementById('total-price');
    const form = document.querySelector('form.order-form');

    /**
     * Fungsi calculateTotal: Mengira jumlah keseluruhan berdasarkan input kuantiti | calculateTotal Function: Calculates total amount based on quantity input
     */
    function calculateTotal() {
        let grandTotal = 0;

        // Menggelung setiap input kuantiti dan mendarabkan dengan harga (daripada atribut 'data-price') | Looping through each quantity input and multiplying with price (from 'data-price' attribute)
        qtyInputs.forEach(input => {
            const price = parseFloat(input.getAttribute('data-price'));
            const quantity = parseInt(input.value) || 0;
            grandTotal += price * quantity;
        });

        // Memformat nombor ke dalam format mata wang Ringgit Malaysia (RM) yang kemas | Formatting numbers into neat Malaysian Ringgit (RM) currency format
        const formatter = new Intl.NumberFormat('ms-MY', { style: 'currency', currency: 'MYR' });
        totalPriceDisplay.textContent = formatter.format(grandTotal);
    }

    // Memasang "event listeners" pada setiap kotak input kuantiti | Installing "event listeners" on each quantity input box
    qtyInputs.forEach(input => {
        // Kemaskini jumlah setiap kali pengguna menaip nilai baru | Update total whenever user types a new value
        input.addEventListener('input', calculateTotal);

        // Logik pembersihan data apabila pengguna keluar dari medan input (peristiwa 'blur') | Data sanitization logic when user exits input field ('blur' event)
        input.addEventListener('blur', function() {
            let val = parseInt(this.value);
            // Jika input bukan nombor atau negatif, setkan kembali kepada nilai 0 | If input is not a number or negative, reset to 0
            if (isNaN(val) || val < 0) {
                this.value = 0;
            } else {
                this.value = val;
            }
            // Panggil semula pengiraan untuk memastikan paparan sentiasa tepat | Recall calculation to ensure display is always accurate
            calculateTotal();
        });
    });

    // Pengesahan (Validation) sebelum borang dihantar ke pelayan (Server) | Validation before form is sent to server
    if (form) {
        form.addEventListener('submit', function(e) {
            // Mendapatkan nilai angka daripada teks paparan harga (buang perkataan 'RM') | Retrieving numeric value from price display text (removing 'RM')
            const totalText = totalPriceDisplay.textContent.replace('RM ', '');
            const totalAmount = parseFloat(totalText);

            // Menghalang penghantaran borang jika pengguna belum memilih sebarang item | Preventing form submission if user has not selected any items
            if (totalAmount <= 0) {
                e.preventDefault();
                alert('Sila pilih sekurang-kurangnya satu jenis biskut sebelum meneruskan tempahan.');
            }
        });
    }
});