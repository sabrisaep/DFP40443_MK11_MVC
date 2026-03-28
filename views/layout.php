<!-- LAYOUT: Template Utama | LAYOUT: Main Template -->
<!-- Ini adalah kerangka utama HTML bagi aplikasi ini. | This is the main HTML framework for this application. 
     Mana-mana View yang dipanggil akan dimasukkan ke dalam bahagian 'content' di bawah. | Any View called will be inserted into the 'content' section below. -->

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo ucfirst($menu); ?></title>
    
    <!-- Mengimport font daripada Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Imperial+Script&family=Mulish:ital,wght@0,200..1000;1,200..1000&family=Questrial&display=swap" rel="stylesheet">
    
    <!-- Memanggil fail CSS utama -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/style.css">
</head>

<body class="page-body">
    <div class="container">
        <div class="header-wrapper">
            <a href="<?= BASE_URL ?>index.php?menu=utama" class="header-link">
                <h2 class="site-title">Biskut Klasik</h2>
            </a>
            <!-- Navigasi Dinamik: Kelas 'active' ditambah berdasarkan menu yang dipilih -->
            <nav>
                <a href="<?= BASE_URL ?>index.php?menu=utama" class="nav-link <?= $menu == 'utama' ? 'active' : '' ?>">Utama</a>
                <a href="<?= BASE_URL ?>index.php?menu=tempah" class="nav-link <?= $menu == 'tempah' ? 'active' : '' ?>">Tempah</a>
                <a href="<?= BASE_URL ?>index.php?menu=invois" class="nav-link <?= $menu == 'invois' ? 'active' : '' ?>">Invois</a>
            </nav>
        </div>

        <!-- Bahagian ini akan memuatkan kandungan dinamik daripada fail view yang dipanggil -->
        <?php include $view; ?>

    </div>
    <footer class="footer-site">
        &copy; <?php echo SITE_YEAR; ?> <?php echo SITE_AUTHOR; ?>
    </footer>

    <!-- Memanggil fail JavaScript utama untuk interaktiviti seperti pengiraan harga -->
    <script src="<?php echo ASSETS_URL; ?>js/script.js"></script>
</body>

</html>