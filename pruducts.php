<?php
// ========================================
// DATA PRODUK ADMIRAL TACTICAL
// ========================================

$products = [
    [
        'id' => 1,
        'name' => 'Sepatu PDL Admiral Tactical',
        'category' => 'PDL',
        'price' => 450000,
        'image' => 'pdl1.jpg',
        'description' => 'Sepatu PDL tactical premium untuk TNI, Polri, dan Pekerja Dinas. Dirancang khusus untuk aktivitas lapangan dengan material berkualitas tinggi.',
        'features' => ['Kulit Asli', 'Anti Air', 'Sol Karet Premium', 'Breathable', 'Ringan & Nyaman'],
        'specifications' => [
            'Material Upper' => 'Full Grain Leather',
            'Material Sol' => 'Rubber Anti Slip',
            'Lining' => 'Mesh Breathable',
            'Weight' => '800 gram/pair',
            'Sizes' => '38-45'
        ],
        'stock' => 50,
        'is_featured' => true,
        'discount' => 0
    ],
    [
        'id' => 2,
        'name' => 'Sepatu PDL Admiral Professional',
        'category' => 'PDL',
        'price' => 475000,
        'image' => 'pdl2.jpg',
        'description' => 'Sepatu PDL dengan material berkualitas tinggi dan teknologi comfort insole untuk kenyamanan maksimal sepanjang hari.',
        'features' => ['Nyaman Dipakai', 'Tahan Lama', 'Breathable', 'Ergonomis', 'Quick Dry'],
        'specifications' => [
            'Material Upper' => 'Premium Synthetic Leather',
            'Material Sol' => 'EVA Rubber',
            'Lining' => 'Moisture Wicking',
            'Weight' => '750 gram/pair',
            'Sizes' => '38-45'
        ],
        'stock' => 35,
        'is_featured' => false,
        'discount' => 0
    ],
    [
        'id' => 3,
        'name' => 'Sepatu PDL Admiral Elite',
        'category' => 'PDL',
        'price' => 500000,
        'image' => 'pdl3.jpg',
        'description' => 'Sepatu PDL elite series dengan teknologi terbaru. Kombinasi sempurna antara kekuatan, kenyamanan, dan style.',
        'features' => ['Premium Quality', 'Ergonomis', 'Anti Slip', 'Water Resistant', 'Shock Absorber'],
        'specifications' => [
            'Material Upper' => 'Nubuck Leather',
            'Material Sol' => 'Vibram Sole',
            'Lining' => 'Memory Foam',
            'Weight' => '850 gram/pair',
            'Sizes' => '38-46'
        ],
        'stock' => 25,
        'is_featured' => true,
        'discount' => 10
    ],
    [
        'id' => 4,
        'name' => 'Sepatu PDH Admiral Classic',
        'category' => 'PDH',
        'price' => 500000,
        'image' => 'pdh1.jpg',
        'description' => 'Sepatu PDH klasik untuk acara resmi dan upacara. Desain elegan dengan finishing glossy yang sempurna.',
        'features' => ['Elegant', 'Glossy Finish', 'Premium Leather', 'Formal Style', 'Comfortable'],
        'specifications' => [
            'Material Upper' => 'Patent Leather',
            'Material Sol' => 'Leather Sole',
            'Lining' => 'Soft Leather',
            'Weight' => '700 gram/pair',
            'Sizes' => '38-45'
        ],
        'stock' => 40,
        'is_featured' => false,
        'discount' => 0
    ],
    [
        'id' => 5,
        'name' => 'Sepatu PDH Admiral Premium',
        'category' => 'PDH',
        'price' => 550000,
        'image' => 'pdh2.jpg',
        'description' => 'Sepatu PDH premium dengan finishing sempurna. Setiap detail dikerjakan dengan teliti untuk hasil maksimal.',
        'features' => ['Handcrafted', 'Comfort Insole', 'Formal Style', 'Mirror Shine', 'Premium Finish'],
        'specifications' => [
            'Material Upper' => 'Calfskin Leather',
            'Material Sol' => 'Genuine Leather',
            'Lining' => 'Premium Pigskin',
            'Weight' => '720 gram/pair',
            'Sizes' => '38-45'
        ],
        'stock' => 30,
        'is_featured' => true,
        'discount' => 0
    ],
    [
        'id' => 6,
        'name' => 'Sepatu PDH Admiral Exclusive',
        'category' => 'PDH',
        'price' => 600000,
        'image' => 'pdh3.jpg',
        'description' => 'Sepatu PDH exclusive untuk pejabat tinggi. Kualitas import dengan craftsmanship terbaik.',
        'features' => ['Luxury', 'Import Quality', 'VIP Edition', 'Handmade', 'Limited Edition'],
        'specifications' => [
            'Material Upper' => 'Italian Leather',
            'Material Sol' => 'Premium Leather Sole',
            'Lining' => 'Italian Calfskin',
            'Weight' => '750 gram/pair',
            'Sizes' => '38-46'
        ],
        'stock' => 15,
        'is_featured' => true,
        'discount' => 5
    ]
];

// Testimoni Pelanggan
$testimonials = [
    [
        'name' => 'Agus Susanto',
        'position' => 'Anggota TNI AD',
        'avatar' => 'AS',
        'rating' => 5,
        'text' => 'Sepatu PDL-nya sangat nyaman dan tahan lama. Sudah 2 tahun pakai masih awet! Kualitas benar-benar premium.',
        'date' => '2024-10-15'
    ],
    [
        'name' => 'Budi Prasetyo',
        'position' => 'Anggota Polri',
        'avatar' => 'BP',
        'rating' => 5,
        'text' => 'Kualitas premium dengan harga terjangkau. Pelayanan customer service juga sangat baik dan responsif.',
        'date' => '2024-09-28'
    ],
    [
        'name' => 'Dedi Wibowo',
        'position' => 'Pegawai Dinas',
        'avatar' => 'DW',
        'rating' => 5,
        'text' => 'Sepatu PDH terbaik yang pernah saya beli. Cocok untuk acara formal dan sangat nyaman dipakai seharian.',
        'date' => '2024-11-05'
    ],
    [
        'name' => 'Eko Nugroho',
        'position' => 'TNI AU',
        'avatar' => 'EN',
        'rating' => 5,
        'text' => 'Pengiriman cepat, packaging rapi. Sepatu sesuai dengan deskripsi. Sangat puas dengan pembelian ini!',
        'date' => '2024-10-20'
    ],
    [
        'name' => 'Fajar Hermawan',
        'position' => 'Security Officer',
        'avatar' => 'FH',
        'rating' => 5,
        'text' => 'Sol sepatunya anti slip, cocok untuk berbagai medan. Harga worth it dengan kualitas yang didapat.',
        'date' => '2024-11-10'
    ],
    [
        'name' => 'Gunawan Santoso',
        'position' => 'Satpol PP',
        'avatar' => 'GS',
        'rating' => 5,
        'text' => 'Sudah order 3 kali untuk tim saya. Semua puas dengan kualitas dan kenyamanannya. Recommended!',
        'date' => '2024-11-01'
    ]
];

// Statistik Perusahaan
$company_stats = [
    [
        'number' => '15+',
        'label' => 'Tahun Pengalaman',
        'icon' => 'fa-calendar-alt'
    ],
    [
        'number' => '50K+',
        'label' => 'Pelanggan Puas',
        'icon' => 'fa-users'
    ],
    [
        'number' => '100+',
        'label' => 'Instansi Terpercaya',
        'icon' => 'fa-building'
    ],
    [
        'number' => '4.9/5',
        'label' => 'Rating Pelanggan',
        'icon' => 'fa-star'
    ]
];

// Fitur Keunggulan
$features = [
    [
        'icon' => 'fa-shield-alt',
        'title' => 'Kualitas Premium',
        'description' => 'Material kulit asli dengan standar internasional dan proses produksi yang ketat'
    ],
    [
        'icon' => 'fa-medal',
        'title' => 'Garansi Resmi',
        'description' => 'Garansi 1 tahun untuk setiap pembelian dengan syarat dan ketentuan berlaku'
    ],
    [
        'icon' => 'fa-truck',
        'title' => 'Pengiriman Cepat',
        'description' => 'Gratis ongkir ke seluruh Indonesia untuk pembelian minimal 2 pasang'
    ],
    [
        'icon' => 'fa-headset',
        'title' => 'Layanan 24/7',
        'description' => 'Customer service siap membantu kapan saja via WhatsApp, telepon, atau email'
    ]
];
?>