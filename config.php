<?php
// ========================================
// KONFIGURASI WEBSITE ADMIRAL TACTICAL
// ========================================

// Informasi Website
define('SITE_NAME', 'Admiral Tactical Footwear');
define('SITE_TAGLINE', 'Sepatu PDL & PDH Premium untuk TNI, Polri, dan Pekerja Dinas');
define('SITE_URL', 'https://admiraltactical.com'); // Ganti dengan domain Anda

// Kontak Informasi
define('CONTACT_PHONE', '081223622807');
define('CONTACT_WHATSAPP', '6281223622807'); // Format internasional
define('CONTACT_EMAIL', 'info@admiraltactical.com');
define('CONTACT_ADDRESS', 'Jl. Raya Industri No. 123, Bekasi, Jawa Barat 17530');

// Social Media Links
define('SOCIAL_FACEBOOK', 'https://facebook.com/admiraltactical');
define('SOCIAL_INSTAGRAM', 'https://instagram.com/admiraltactical');
define('SOCIAL_TWITTER', 'https://twitter.com/admiraltactical');
define('SOCIAL_TIKTOK', 'https://tiktok.com/@admiraltactical');
define('SOCIAL_YOUTUBE', 'https://youtube.com/@admiraltactical');

// Business Hours
define('BUSINESS_HOURS', 'Senin - Sabtu: 08:00 - 17:00 WIB');

// SEO Meta Tags
define('META_DESCRIPTION', 'Admiral Tactical Footwear - Produsen sepatu PDL dan PDH premium untuk TNI, Polri, dan pekerja dinas. Kualitas terjamin, harga terjangkau, pengiriman ke seluruh Indonesia.');
define('META_KEYWORDS', 'sepatu PDL, sepatu PDH, sepatu TNI, sepatu Polri, sepatu dinas, sepatu tactical, Admiral Tactical');
define('META_AUTHOR', 'Admiral Tactical Footwear');

// Google Analytics (Opsional)
define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX'); // Ganti dengan ID Anda

// Pixel Facebook (Opsional)
define('FACEBOOK_PIXEL_ID', 'XXXXXXXXXX'); // Ganti dengan ID Anda

// Pengaturan Tampilan
define('PRODUCTS_PER_PAGE', 6);
define('SHOW_PRICE', true);
define('ENABLE_CHAT', true);

// Path
define('BASE_PATH', __DIR__ . '/..');
define('ASSETS_PATH', '/assets');
define('IMAGES_PATH', ASSETS_PATH . '/images');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (Matikan di production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Untuk Production
error_reporting(0);
ini_set('display_errors', 0);
?>