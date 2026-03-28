    <!-- VIEW: Halaman Ralat 404 | VIEW: 404 Error Page -->
    <!-- Paparan ini akan dipanggil oleh Controller jika menu atau halaman yang dicari tidak wujud | This display will be called by Controller if menu or page sought does not exist -->
    <div class="error-container">
        <h1>404</h1>
        <p>Maaf, halaman tidak dijumpai.</p>
        
        <!-- Kembali ke halaman utama menggunakan pemalar BASE_URL yang ditetapkan dalam konfigurasi | Back to home page using BASE_URL constant set in configuration -->
        <a href="<?= BASE_URL ?>index.php?menu=utama">Kembali ke Utama</a>
    </div>