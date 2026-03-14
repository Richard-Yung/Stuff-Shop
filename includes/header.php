<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>Stuffsus - Premium Shop</title>
    <meta name="description" content="Boutique e-commerce minimaliste premium">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <!-- Page Loader -->
    <div class="page-loader">
        <div class="loader-logo">Stuffsus</div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="header-inner">
            <a href="/index.php" class="logo">Stuffsus</a>
            
            <nav class="nav-desktop">
                <a href="/index.php" class="nav-link <?php echo $current_page === 'index' ? 'active' : ''; ?>">Accueil</a>
                <a href="/shop.php" class="nav-link <?php echo $current_page === 'shop' ? 'active' : ''; ?>">Boutique</a>
                <a href="/about.php" class="nav-link <?php echo $current_page === 'about' ? 'active' : ''; ?>">À propos</a>
                <a href="/contact.php" class="nav-link <?php echo $current_page === 'contact' ? 'active' : ''; ?>">Contact</a>
            </nav>
            
            <div class="header-actions">
                <div class="header-search">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Rechercher...">
                </div>
                <a href="/cart.php" class="icon-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                    <span class="cart-badge"></span>
                </a>
                <button class="icon-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </button>
            </div>
        </div>
    </header>
