# 🚀 Deployment Checklist - Admiral Tactical

## Pre-Deployment (Sebelum Upload)

### 1. Konfigurasi File
- [ ] Edit `config/config.php`
  - [ ] Update SITE_NAME
  - [ ] Update SITE_URL dengan domain Anda
  - [ ] Update CONTACT_PHONE
  - [ ] Update CONTACT_WHATSAPP (format: 628xxx)
  - [ ] Update CONTACT_EMAIL
  - [ ] Update CONTACT_ADDRESS
  - [ ] Update semua SOCIAL_* links

### 2. Data Produk
- [ ] Update data produk di `data/products.php`
- [ ] Siapkan gambar produk (800x800px, max 200KB)
- [ ] Pastikan nama file gambar sesuai dengan data
- [ ] Upload gambar ke `assets/images/`

### 3. Gambar & Assets
- [ ] Logo website (`logo.png`)
- [ ] Favicon (`favicon.png`)
- [ ] Gambar produk PDL (pdl1.jpg, pdl2.jpg, pdl3.jpg)
- [ ] Gambar produk PDH (pdh1.jpg, pdh2.jpg, pdh3.jpg)
- [ ] Placeholder image (`placeholder.jpg`)

### 4. Testing Lokal (Optional)
- [ ] Test di localhost/XAMPP
- [ ] Cek semua link
- [ ] Cek responsive design
- [ ] Cek WhatsApp integration

---

## Deployment ke Hosting

### 1. Persiapan Hosting
- [ ] Beli hosting & domain
- [ ] Setup DNS (point domain ke hosting)
- [ ] Tunggu propagasi DNS (24-48 jam)
- [ ] Akses cPanel/Hosting panel

### 2. Upload Files

#### Via cPanel File Manager:
- [ ] Login ke cPanel
- [ ] Buka File Manager
- [ ] Navigate ke `public_html` atau `www`
- [ ] Upload file ZIP
- [ ] Extract ZIP di server
- [ ] Hapus file ZIP

#### Via FTP/SFTP:
- [ ] Install FileZilla
- [ ] Connect ke hosting (host, user, password)
- [ ] Upload semua file ke `public_html`
- [ ] Pastikan struktur folder sama

### 3. Set File Permissions
```
Folders: 755
Files:   644
```

Khusus untuk:
- [ ] `assets/images/` → 755 (write access)
- [ ] `config/config.php` → 644
- [ ] `.htaccess` → 644

### 4. SSL Certificate
- [ ] Install SSL (Let's Encrypt - FREE)
- [ ] Force HTTPS di `.htaccess`
- [ ] Test: https://yourdomain.com

---

## Post-Deployment

### 1. Testing Website
- [ ] Akses website: https://yourdomain.com
- [ ] Test semua halaman:
  - [ ] Home
  - [ ] Products section
  - [ ] About section
  - [ ] Testimonials
  - [ ] Contact section
- [ ] Test filter produk (PDL/PDH)
- [ ] Test WhatsApp button
- [ ] Test email links
- [ ] Test social media links

### 2. Responsive Testing
Test di berbagai device:
- [ ] Desktop (1920x1080)
- [ ] Laptop (1366x768)
- [ ] Tablet (768x1024)
- [ ] Mobile (375x667)
- [ ] Mobile Landscape

Browser Testing:
- [ ] Chrome
- [ ] Firefox
- [ ] Safari
- [ ] Edge
- [ ] Opera

### 3. SEO Setup
- [ ] Submit sitemap ke Google Search Console
- [ ] Setup Google Analytics
- [ ] Setup Facebook Pixel (optional)
- [ ] Verify meta tags (title, description)
- [ ] Check Open Graph tags
- [ ] Test dengan: https://search.google.com/test/rich-results

### 4. Performance Check
- [ ] Google PageSpeed Insights (min 80/100)
- [ ] GTmetrix (Grade A/B)
- [ ] Image optimization
- [ ] Browser caching enabled
- [ ] GZIP compression enabled

### 5. Security Check
- [ ] HTTPS working
- [ ] Directory browsing disabled
- [ ] Error pages working (404, 500)
- [ ] PHP errors hidden (production mode)
- [ ] SQL injection protection active
- [ ] XSS protection active

---

## Optional Enhancements

### Marketing & Analytics
- [ ] Setup Facebook Business Page
- [ ] Setup Instagram Business Account
- [ ] Create Google My Business listing
- [ ] Setup WhatsApp Business
- [ ] Add Google Analytics events tracking
- [ ] Setup conversion tracking

### Additional Features
- [ ] Add live chat (Tawk.to, Tidio)
- [ ] Add product search functionality
- [ ] Add wishlist feature
- [ ] Add shopping cart
- [ ] Add customer login/register
- [ ] Add blog section
- [ ] Add FAQ page

### Email Marketing
- [ ] Setup email newsletter
- [ ] Integrate Mailchimp/SendGrid
- [ ] Create email templates
- [ ] Setup autoresponder

---

## Maintenance Schedule

### Daily
- [ ] Check website accessibility
- [ ] Monitor WhatsApp messages
- [ ] Respond to inquiries

### Weekly
- [ ] Check Google Analytics
- [ ] Update stock/products if needed
- [ ] Check website speed
- [ ] Backup website files

### Monthly
- [ ] Update testimonials
- [ ] Add new products
- [ ] Check broken links
- [ ] Review SEO rankings
- [ ] Full website backup

### Quarterly
- [ ] Security audit
- [ ] Performance optimization
- [ ] Update dependencies
- [ ] Review & update content

---

## Emergency Contacts

### Hosting Support
- Hosting Provider: __________________
- Phone: __________________
- Email: __________________
- Live Chat: __________________

### Domain Registrar
- Provider: __________________
- Account: __________________
- Email: __________________

### Developer Contact
- Name: __________________
- Phone: __________________
- Email: __________________

---

## Backup Locations

### File Backups
- Location 1: __________________
- Location 2: __________________
- Cloud: __________________

### Database Backups (if any)
- Location 1: __________________
- Location 2: __________________

---

## Notes & Issues

### Deployment Date: __________________

### Issues Found:
1. ____________________________________
2. ____________________________________
3. ____________________________________

### Resolved:
1. ____________________________________
2. ____________________________________
3. ____________________________________

### Pending:
1. ____________________________________
2. ____________________________________
3. ____________________________________

---

**✅ Deployment Complete!**

Website URL: https://___________________
Admin Panel: https://___________________
Deployed by: ___________________
Date: ___________________

---

**Next Steps:**
1. Monitor website for 24 hours
2. Test all functionalities
3. Collect user feedback
4. Plan improvements

**Happy Selling! 🚀**