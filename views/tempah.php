<!-- VIEW: Borang Tempahan | VIEW: Booking Form -->
<!-- Menyediakan antaramuka untuk pengguna memilih produk dan memasukkan kuantiti | Provides interface for users to select products and enter quantity -->

<h1 class="page-title">Borang Tempahan</h1>
<!-- Data borang dihantar semula ke index.php?menu=tempah menggunakan kaedah POST | Form data sent back to index.php?menu=tempah using POST method -->
<form action="<?= BASE_URL ?>index.php?menu=tempah" method="POST" class="order-form">
    <div class="product-grid">
        <?php foreach ($data as $produk): ?>
            <div class="product-card">
                <img src="<?= IMG_URL . htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama']) ?>" class="product-image">
                <h3 class="product-name"><?= htmlspecialchars($produk['nama']) ?></h3>

                <!-- Paparan pilihan saiz dan harga bagi setiap produk | Display of size options and prices for each product -->
                <?php foreach ($produk['harga'] as $saiz_key => $harga): ?>
                    <div class="product-option">
                        <label for="produk_<?= $produk['id'] ?>_<?= $saiz_key ?>" class="option-label">
                            <span class="option-name"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $saiz_key))) ?></span>
                            <span class="option-price">RM <?= number_format($harga, 2) ?></span>
                        </label>
                        <input type="number"
                            id="produk_<?= $produk['id'] ?>_<?= $saiz_key ?>"
                            name="tempahan[<?= $produk['id'] ?>][<?= $saiz_key ?>]"
                            min="0" value="0"
                            data-price="<?= $harga ?>"
                            class="qty-input">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="checkout-section">
        <div class="total-display">
            <!-- ID 'total-price' digunakan oleh JavaScript untuk kemas kini harga secara 'real-time' | ID 'total-price' used by JavaScript for real-time price updates -->
            <span class="total-label">Jumlah Harga:</span>
            <span class="total-amount" id="total-price">RM 0.00</span>
        </div>
        <div class="form-group">
            <!-- Input nama pelanggan adalah wajib (required) | Customer name input is required -->
            <label for="nama" class="input-label">Nama Penuh Anda:</label>
            <input type="text" id="nama" name="nama_pelanggan" placeholder="Contoh: Ali Bin Abu" required class="checkout-input">
        </div>
        <button type="submit" class="checkout-button">Teruskan</button>
    </div>
</form>