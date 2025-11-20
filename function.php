<?php
// ========================================
// HELPER FUNCTIONS
// ========================================

/**
 * Filter produk berdasarkan kategori
 */
function filterProducts($products, $category = 'all') {
    if ($category === 'all' || empty($category)) {
        return $products;
    }
    return array_filter($products, function($product) use ($category) {
        return strtolower($product['category']) === strtolower($category);
    });
}

/**
 * Format harga ke Rupiah
 */
function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

/**
 * Hitung harga setelah diskon
 */
function calculateDiscountPrice($price, $discount) {
    if ($discount > 0) {
        return $price - ($price * $discount / 100);
    }
    return $price;
}

/**
 * Generate WhatsApp link dengan pesan
 */
function generateWhatsAppLink($productName, $phone = null) {
    if ($phone === null) {
        $phone = CONTACT_WHATSAPP;
    }
    $message = "Halo, saya ingin pesan " . $productName . ". Apakah masih tersedia?";
    return "https://wa.me/" . $phone . "?text=" . urlencode($message);
}

/**
 * Ambil produk berdasarkan ID
 */
function getProductById($products, $id) {
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

/**
 * Ambil produk featured
 */
function getFeaturedProducts($products, $limit = 3) {
    $featured = array_filter($products, function($product) {
        return isset($product['is_featured']) && $product['is_featured'] === true;
    });
    return array_slice($featured, 0, $limit);
}

/**
 * Generate star rating HTML
 */
function generateStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $stars .= '<i class="fas fa-star"></i>';
        } else {
            $stars .= '<i class="far fa-star"></i>';
        }
    }
    return $stars;
}

/**
 * Sanitize input untuk keamanan
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validasi email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Format tanggal ke Bahasa Indonesia
 */
function formatDateIndo($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $split = explode('-', $date);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

/**
 * Generate meta tags untuk SEO
 */
function generateMetaTags($title = '', $description = '', $image = '') {
    $siteTitle = !empty($title) ? $title . ' - ' . SITE_NAME : SITE_NAME . ' - ' . SITE_TAGLINE;
    $metaDescription = !empty($description) ? $description : META_DESCRIPTION;
    $metaImage = !empty($image) ? SITE_URL . IMAGES_PATH . '/' . $image : SITE_URL . IMAGES_PATH . '/logo.png';
    
    echo '<title>' . htmlspecialchars($siteTitle) . '</title>' . "\n";
    echo '<meta name="description" content="' . htmlspecialchars($metaDescription) . '">' . "\n";
    echo '<meta name="keywords" content="' . META_KEYWORDS . '">' . "\n";
    echo '<meta name="author" content="' . META_AUTHOR . '">' . "\n";
    
    // Open Graph Meta Tags
    echo '<meta property="og:title" content="' . htmlspecialchars($siteTitle) . '">' . "\n";
    echo '<meta property="og:description" content="' . htmlspecialchars($metaDescription) . '">' . "\n";
    echo '<meta property="og:image" content="' . $metaImage . '">' . "\n";
    echo '<meta property="og:url" content="' . SITE_URL . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    
    // Twitter Card Meta Tags
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . htmlspecialchars($siteTitle) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . htmlspecialchars($metaDescription) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . $metaImage . '">' . "\n";
}

/**
 * Get current page name
 */
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Check if current page is active
 */
function isActivePage($page) {
    return getCurrentPage() === $page ? 'active' : '';
}

/**
 * Generate breadcrumb
 */
function generateBreadcrumb($items) {
    $html = '<nav class="breadcrumb"><ol>';
    foreach ($items as $label => $url) {
        if ($url) {
            $html .= '<li><a href="' . $url . '">' . $label . '</a></li>';
        } else {
            $html .= '<li class="active">' . $label . '</li>';
        }
    }
    $html .= '</ol></nav>';
    return $html;
}

/**
 * Format nomor telepon
 */
function formatPhone($phone) {
    // Format: 0812-3456-7890
    return preg_replace('/(\d{4})(\d{4})(\d{4})/', '$1-$2-$3', $phone);
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . $suffix;
    }
    return $text;
}

/**
 * Generate slug dari string
 */
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Check if product is on sale
 */
function isOnSale($product) {
    return isset($product['discount']) && $product['discount'] > 0;
}

/**
 * Get discount badge text
 */
function getDiscountBadge($discount) {
    return $discount > 0 ? '-' . $discount . '%' : '';
}

/**
 * Calculate product rating average
 */
function calculateAverageRating($testimonials) {
    if (empty($testimonials)) {
        return 0;
    }
    
    $total = 0;
    foreach ($testimonials as $testimonial) {
        $total += $testimonial['rating'];
    }
    
    return round($total / count($testimonials), 1);
}

/**
 * Get recent testimonials
 */
function getRecentTestimonials($testimonials, $limit = 3) {
    usort($testimonials, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    return array_slice($testimonials, 0, $limit);
}

/**
 * Check if product is in stock
 */
function isInStock($product) {
    return isset($product['stock']) && $product['stock'] > 0;
}

/**
 * Get stock status text
 */
function getStockStatus($stock) {
    if ($stock > 20) {
        return 'Stok Tersedia';
    } elseif ($stock > 0) {
        return 'Stok Terbatas (' . $stock . ' tersisa)';
    } else {
        return 'Habis';
    }
}
?>