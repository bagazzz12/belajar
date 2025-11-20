<?php
// ========================================
// ADMIRAL TACTICAL FOOTWEAR - MAIN PAGE
// ========================================

// Load configuration and dependencies
require_once 'config/config.php';
require_once 'includes/functions.php';
require_once 'data/products.php';

// Get selected category from URL
$selectedCategory = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';

// Filter products based on category
$filteredProducts = filterProducts($products, $selectedCategory);

// Get featured products
$featuredProducts = getFeaturedProducts($products, 3);

// Get recent testimonials
$recentTestimonials = getRecentTestimonials($testimonials, 6);

// Calculate average rating
$averageRating = calculateAverageRating($testimonials);

// Include header
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title animate-fade-in-up">
                <?php echo SITE_NAME; ?>
            </h1>
            <p class="hero-subtitle animate-fade-in-up delay-1">
                <?php echo SITE_TAGLINE; ?>
            </p>
            <div class="hero-stats animate-fade-in-up delay-2">
                <div class="stat-item">
                    <i class="fas fa-star"></i>
                    <span><?php echo $averageRating; ?>/5.0 Rating</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <span>50K+ Pelanggan</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Gratis Ongkir</span>
                </div>
            </div>
            <div class="hero-buttons animate-fade-in-up delay-3">
                <a href="#products" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-cart"></i> Lihat Produk
                </a>
                <a href="<?php echo generateWhatsAppLink('Konsultasi Produk'); ?>" class="btn btn-secondary btn-lg" target="_blank">
                    <i class="fab fa-whatsapp"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>
    <div class="hero-scroll-indicator">
        <a href="#features">
            <i class="fas fa-chevron-down"></i>
        </a>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="features">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Mengapa Pilih Kami?</h2>
            <p class="section-subtitle">Komitmen kami untuk memberikan produk terbaik dengan layanan terpercaya</p>
        </div>
        <div class="features-grid">
            <?php foreach ($features as $feature): ?>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas <?php echo $feature['icon']; ?>"></i>
                </div>
                <h3><?php echo htmlspecialchars($feature['title']); ?></h3>
                <p><?php echo htmlspecialchars($feature['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products" id="products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Produk Kami</h2>
            <p class="section-subtitle">Koleksi lengkap sepatu PDL dan PDH berkualitas premium</p>
        </div>

        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <a href="?category=all#products" 
               class="filter-btn <?php echo $selectedCategory === 'all' ? 'active' : ''; ?>">
                <i class="fas fa-th"></i> Semua Produk
                <span class="badge"><?php echo count($products); ?></span>
            </a>
            <a href="?category=PDL#products" 
               class="filter-btn <?php echo $selectedCategory === 'PDL' ? 'active' : ''; ?>">
                <i class="fas fa-boot"></i> PDL
                <span class="badge"><?php echo count(filterProducts($products, 'PDL')); ?></span>
            </a>
            <a href="?category=PDH#products" 
               class="filter-btn <?php echo $selectedCategory === 'PDH' ? 'active' : ''; ?>">
                <i class="fas fa-shoe-prints"></i> PDH
                <span class="badge"><?php echo count(filterProducts($products, 'PDH')); ?></span>
            </a>
        </div>

        <!-- Products Grid -->
        <div class="products-grid">
            <?php if (empty($filteredProducts)): ?>
                <div class="no-products">
                    <i class="fas fa-box-open"></i>
                    <p>Tidak ada produk dalam kategori ini.</p>
                </div>
            <?php else: ?>
                <?php foreach ($filteredProducts as $product): ?>
                    <div class="product-card">
                        <!-- Product Image -->
                        <div class="product-image">
                            <span class="product-badge <?php echo strtolower($product['category']); ?>">
                                <?php echo htmlspecialchars($product['category']); ?>
                            </span>
                            
                            <?php if (isOnSale($product)): ?>
                            <span class="discount-badge">
                                <?php echo getDiscountBadge($product['discount']); ?>
                            </span>
                            <?php endif; ?>
                            
                            <?php if (!isInStock($product)): ?>
                            <span class="stock-badge sold-out">Habis</span>
                            <?php endif; ?>
                            
                            <img src="<?php echo IMAGES_PATH . '/' . $product['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='<?php echo IMAGES_PATH; ?>/placeholder.jpg'">
                            
                            <div class="product-overlay">
                                <a href="<?php echo generateWhatsAppLink($product['name']); ?>" 
                                   class="btn btn-view" 
                                   target="_blank">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="product-info">
                            <span class="product-category">
                                <?php echo htmlspecialchars($product['category']); ?>
                            </span>
                            
                            <h3 class="product-name">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h3>
                            
                            <p class="product-description">
                                <?php echo htmlspecialchars(truncateText($product['description'], 80)); ?>
                            </p>

                            <!-- Product Features -->
                            <div class="product-features">
                                <?php foreach (array_slice($product['features'], 0, 3) as $feature): ?>
                                    <span class="feature-tag">
                                        <i class="fas fa-check"></i> <?php echo htmlspecialchars($feature); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>

                            <!-- Stock Status -->
                            <div class="stock-status <?php echo isInStock($product) ? 'in-stock' : 'out-stock'; ?>">
                                <i class="fas fa-box"></i>
                                <?php echo getStockStatus($product['stock']); ?>
                            </div>

                            <!-- Product Footer -->
                            <div class="product-footer">
                                <div class="product-price-wrapper">
                                    <?php if (isOnSale($product)): ?>
                                        <span class="product-price-old">
                                            <?php echo formatPrice($product['price']); ?>
                                        </span>
                                        <span class="product-price">
                                            <?php echo formatPrice(calculateDiscountPrice($product['price'], $product['discount'])); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="product-price">
                                            <?php echo formatPrice($product['price']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (isInStock($product)): ?>
                                <a href="<?php echo generateWhatsAppLink($product['name']); ?>" 
                                   class="btn-order" 
                                   target="_blank">
                                    <i class="fab fa-whatsapp"></i> Pesan Sekarang
                                </a>
                                <?php else: ?>
                                <button class="btn-order disabled" disabled>
                                    <i class="fas fa-ban"></i> Stok Habis
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner">
            <div class="cta-content">
                <h3><i class="fas fa-gift"></i> Promo Spesial!</h3>
                <p>Dapatkan diskon hingga 20% untuk pembelian 3 pasang atau lebih</p>
                <a href="<?php echo generateWhatsAppLink('Promo Pembelian 3 Pasang'); ?>" 
                   class="btn btn-primary" 
                   target="_blank">
                    <i class="fab fa-whatsapp"></i> Tanya Promo
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <div class="section-header text-left">
                    <h2 class="section-title">Tentang <?php echo SITE_NAME; ?></h2>
                    <p class="section-subtitle">Pengalaman dan dedikasi dalam menghadirkan produk terbaik</p>
                </div>
                
                <p class="about-description">
                    <?php echo SITE_NAME; ?> adalah produsen sepatu PDL dan PDH terkemuka di Indonesia yang telah 
                    berpengalaman lebih dari 15 tahun dalam memproduksi alas kaki berkualitas tinggi untuk TNI, Polri, 
                    dan pekerja dinas lainnya.
                </p>
                
                <p class="about-description">
                    Kami berkomitmen untuk menyediakan produk dengan standar kualitas internasional, menggunakan 
                    bahan baku pilihan dan proses produksi yang teliti. Setiap pasang sepatu kami dirancang untuk 
                    memberikan kenyamanan maksimal dan daya tahan luar biasa.
                </p>

                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Bahan Material Premium</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Garansi Resmi 1 Tahun</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Sertifikat SNI & ISO</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Dipercaya 100+ Instansi</span>
                    </div>
                </div>

                <a href="#contact" class="btn btn-primary">
                    <i class="fas fa-phone"></i> Hubungi Kami
                </a>
            </div>

            <div class="about-stats-section">
                <div class="about-stats">
                    <?php foreach ($company_stats as $stat): ?>
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas <?php echo $stat['icon']; ?>"></i>
                        </div>
                        <div class="stat-number"><?php echo $stat['number']; ?></div>
                        <div class="stat-label"><?php echo $stat['label']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials" id="testimonials">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Apa Kata Pelanggan Kami</h2>
            <p class="section-subtitle">Kepuasan pelanggan adalah prioritas utama kami</p>
            <div class="rating-summary">
                <div class="rating-stars">
                    <?php echo generateStars(floor($averageRating)); ?>
                </div>
                <span class="rating-text"><?php echo $averageRating; ?> dari 5.0 (<?php echo count($testimonials); ?> ulasan)</span>
            </div>
        </div>

        <div class="testimonials-grid">
            <?php foreach ($recentTestimonials as $testimonial): ?>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <?php echo htmlspecialchars($testimonial['avatar']); ?>
                        </div>
                        <div class="author-info">
                            <h4><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                            <p><?php echo htmlspecialchars($testimonial['position']); ?></p>
                        </div>
                    </div>
                    <div class="stars">
                        <?php echo generateStars($testimonial['rating']); ?>
                    </div>
                </div>
                
                <p class="testimonial-text">
                    "<?php echo htmlspecialchars($testimonial['text']); ?>"
                </p>
                
                <div class="testimonial-footer">
                    <i class="fas fa-calendar"></i>
                    <span><?php echo formatDateIndo($testimonial['date']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact" id="contact">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Hubungi Kami</h2>
            <p class="section-subtitle">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami</p>
        </div>

        <div class="contact-content">
            <!-- Contact Info -->
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Alamat</h4>
                        <p><?php echo CONTACT_ADDRESS; ?></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Telepon</h4>
                        <p><a href="tel:<?php echo CONTACT_PHONE; ?>"><?php echo formatPhone(CONTACT_PHONE); ?></a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Email</h4>
                        <p><a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-details">
                        <h4>WhatsApp</h4>
                        <p><a href="<?php echo generateWhatsAppLink('Halo, saya ingin bertanya'); ?>" target="_blank"><?php echo formatPhone(CONTACT_PHONE); ?></a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="contact-details">
                        <h4>Jam Operasional</h4>
                        <p><?php echo BUSINESS_HOURS; ?></p>
                    </div>
                </div>
            </div>

            <!-- Contact Form / Map -->
            <div class="contact-form-section">
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d106.72894995820312!3d-6.238824599999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b4e6984b7e5%3A0x9e3e11f54c0d1b8!2sBekasi%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1234567890" 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="quick-contact">
                    <h3><i class="fas fa-rocket"></i> Butuh Respon Cepat?</h3>
                    <p>Hubungi kami langsung melalui WhatsApp untuk respons lebih cepat</p>
                    <a href="<?php echo generateWhatsAppLink('Halo, saya ingin konsultasi produk'); ?>" 
                       class="btn btn-whatsapp btn-lg btn-block" 
                       target="_blank">
                        <i class="fab fa-whatsapp"></i> Chat WhatsApp Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include 'includes/footer.php';
?>