<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= defined('SITE_NAME') ? SITE_NAME : 'Digital Frame Store' ?> - Premium Digital Photo Frames</title>
    <meta name="description" content="Shop premium digital photo frames in Canada. WiFi-enabled smart frames with easy photo sharing. Free shipping over $150.">
    
    <!-- Favicon -->
    <link rel="icon" href="/public/assets/favicon.ico" type="image/x-icon">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-top">
                <div class="announcement-bar">
                    <p>🎉 Free Shipping on Orders Over $150 CAD | 30-Day Returns</p>
                </div>
            </div>
            
            <div class="header-main">
                <div class="logo">
                    <a href="/">
                        <h1><?= defined('SITE_NAME') ? SITE_NAME : 'Digital Frame Store' ?></h1>
                    </a>
                </div>
                
                <nav class="main-nav">
                    <ul>
                        <li><a href="/products">Products</a></li>
                        <li><a href="/pages/about-us">About</a></li>
                        <li><a href="/pages/contact-us">Contact</a></li>
                        <li><a href="/account">Account</a></li>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <a href="/cart" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <button class="mobile-menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="site-main">
