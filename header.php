<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <?php generateMetaTags(); ?>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo IMAGES_PATH; ?>/favicon.png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/responsive.css">
    
    <?php if (defined('GOOGLE_ANALYTICS_ID') && GOOGLE_ANALYTICS_ID): ?>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo GOOGLE_ANALYTICS_ID; ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo GOOGLE_ANALYTICS_ID; ?>');
    </script>
    <?php endif; ?>
    
    <?php if (defined('FACEBOOK_PIXEL_ID') && FACEBOOK_PIXEL_ID): ?>
    <!-- Facebook Pixel -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '<?php echo FACEBOOK_PIXEL_ID; ?>');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=<?php echo FACEBOOK_PIXEL_ID; ?>&ev=PageView&noscript=1"/>
    </noscript>
    <?php endif; ?>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <a href="tel:<?php echo CONTACT_PHONE; ?>">
                        <i class="fas fa-phone"></i> <?php echo formatPhone(CONTACT_PHONE); ?>
                    </a>
                    <a href="mailto:<?php echo CONTACT_EMAIL; ?>">
                        <i class="fas fa-envelope"></i> <?php echo CONTACT_EMAIL; ?>
                    </a>
                </div>
                <div class="top-bar-right">
                    <span><i class="fas fa-clock"></i> <?php echo BUSINESS_HOURS; ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="<?php echo SITE_URL; ?>" class="logo">
                    <i class="fas fa-boot"></i>
                    <span><?php echo SITE_NAME; ?></span>
                </a>
                
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php" class="<?php echo isActivePage('index'); ?>">
                        <i class="fas fa-home"></i> Home
                    </a></li>
                    <li><a href="index.php#products" class="<?php echo isActivePage('products'); ?>">
                        <i class="fas fa-shopping-bag"></i> Produk
                    </a></li>
                    <li><a href="index.php#about" class="<?php echo isActivePage('about'); ?>">
                        <i class="fas fa-info-circle"></i> Tentang
                    </a></li>
                    <li><a href="index.php#testimonials" class="<?php echo isActivePage('testimonials'); ?>">
                        <i class="fas fa-star"></i> Testimoni
                    </a></li>
                    <li><a href="index.php#contact" class="<?php echo isActivePage('contact'); ?>">
                        <i class="fas fa-phone-alt"></i> Kontak
                    </a></li>
                </ul>
                
                <div class="nav-actions">
                    <a href="<?php echo generateWhatsAppLink('Konsultasi Produk'); ?>" class="btn btn-whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i> Hubungi Kami
                    </a>
                    <button class="mobile-menu-btn" id="mobileMenuBtn">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay">
        <div class="mobile-menu">
            <div class="mobile-menu-header">
                <span class="logo"><?php echo SITE_NAME; ?></span>
                <button class="close-btn" id="closeMobileMenu">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <ul class="mobile-nav-links">
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="index.php#products"><i class="fas fa-shopping-bag"></i> Produk</a></li>
                <li><a href="index.php#about"><i class="fas fa-info-circle"></i> Tentang</a></li>
                <li><a href="index.php#testimonials"><i class="fas fa-star"></i> Testimoni</a></li>
                <li><a href="index.php#contact"><i class="fas fa-phone-alt"></i> Kontak</a></li>
            </ul>
            <div class="mobile-menu-footer">
                <a href="<?php echo generateWhatsAppLink('Konsultasi Produk'); ?>" class="btn btn-whatsapp btn-block" target="_blank">
                    <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>