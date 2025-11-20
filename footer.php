<!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <h3><i class="fas fa-boot"></i> <?php echo SITE_NAME; ?></h3>
                    <p><?php echo SITE_TAGLINE; ?></p>
                    <p>Produsen sepatu PDL dan PDH terpercaya sejak tahun 2009. Melayani seluruh Indonesia dengan standar kualitas internasional.</p>
                    <div class="social-media">
                        <?php if (defined('SOCIAL_FACEBOOK') && SOCIAL_FACEBOOK): ?>
                        <a href="<?php echo SOCIAL_FACEBOOK; ?>" class="social-btn facebook" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (defined('SOCIAL_INSTAGRAM') && SOCIAL_INSTAGRAM): ?>
                        <a href="<?php echo SOCIAL_INSTAGRAM; ?>" class="social-btn instagram" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (defined('SOCIAL_TWITTER') && SOCIAL_TWITTER): ?>
                        <a href="<?php echo SOCIAL_TWITTER; ?>" class="social-btn twitter" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (defined('SOCIAL_TIKTOK') && SOCIAL_TIKTOK): ?>
                        <a href="<?php echo SOCIAL_TIKTOK; ?>" class="social-btn tiktok" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (defined('SOCIAL_YOUTUBE') && SOCIAL_YOUTUBE): ?>
                        <a href="<?php echo SOCIAL_YOUTUBE; ?>" class="social-btn youtube" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-angle-right"></i> Home</a></li>
                        <li><a href="index.php#products"><i class="fas fa-angle-right"></i> Produk Kami</a></li>
                        <li><a href="index.php#about"><i class="fas fa-angle-right"></i> Tentang Kami</a></li>
                        <li><a href="index.php#testimonials"><i class="fas fa-angle-right"></i> Testimoni</a></li>
                        <li><a href="index.php#contact"><i class="fas fa-angle-right"></i> Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Products -->
                <div class="footer-section">
                    <h3>Kategori Produk</h3>
                    <ul class="footer-links">
                        <li><a href="index.php?category=PDL#products"><i class="fas fa-angle-right"></i> Sepatu PDL</a></li>
                        <li><a href="index.php?category=PDH#products"><i class="fas fa-angle-right"></i> Sepatu PDH</a></li>
                        <li><a href="index.php?category=all#products"><i class="fas fa-angle-right"></i> Semua Produk</a></li>
                    </ul>
                    <h3 class="mt-4">Informasi</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-angle-right"></i> Cara Pemesanan</a></li>
                        <li><a href="#"><i class="fas fa-angle-right"></i> Metode Pembayaran</a></li>
                        <li><a href="#"><i class="fas fa-angle-right"></i> Kebijakan Privasi</a></li>
                        <li><a href="#"><i class="fas fa-angle-right"></i> Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-section">
                    <h3>Hubungi Kami</h3>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo CONTACT_ADDRESS; ?></span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo CONTACT_PHONE; ?>"><?php echo formatPhone(CONTACT_PHONE); ?></a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a>
                        </li>
                        <li>
                            <i class="fab fa-whatsapp"></i>
                            <a href="<?php echo generateWhatsAppLink('Halo, saya ingin bertanya'); ?>" target="_blank">
                                <?php echo formatPhone(CONTACT_PHONE); ?>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span><?php echo BUSINESS_HOURS; ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Newsletter (Optional) -->
            <div class="newsletter-section">
                <div class="newsletter-content">
                    <div class="newsletter-text">
                        <h3><i class="fas fa-envelope-open-text"></i> Subscribe Newsletter</h3>
                        <p>Dapatkan info terbaru tentang produk dan promo spesial kami!</p>
                    </div>
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="email" placeholder="Masukkan email Anda" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
                    <p>Designed with <i class="fas fa-heart" style="color: #e74c3c;"></i> by Admiral Tech Team</p>
                </div>
                <div class="payment-methods">
                    <span>We Accept:</span>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fas fa-credit-card"></i>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <?php if (ENABLE_CHAT): ?>
    <a href="<?php echo generateWhatsAppLink('Halo, saya ingin bertanya tentang produk Admiral Tactical'); ?>" 
       class="whatsapp-float" 
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php endif; ?>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- JavaScript Files -->
    <script src="<?php echo ASSETS_PATH; ?>/js/main.js"></script>
    
    <!-- Smooth Scroll Polyfill for older browsers -->
    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>