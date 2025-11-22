<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supermarket Felix - Belanja Mudah, Harga Terjangkau</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('css/home.css')}}">
</head>
<body>
    <!-- Loading Spinner -->
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="logo">
                <i class="fas fa-shopping-basket"></i>
                Supermarket Felix
            </div>
            <div class="search-bar">
                <input type="text" id="search-input" placeholder="Cari produk yang Anda inginkan...">
                <button onclick="searchProducts()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div class="header-actions">
                <div class="header-action" title="Akun Saya">
                    <i class="fas fa-user"></i>
                </div>
                <div class="header-action" title="Wishlist">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="header-action" onclick="showPage('cart-page')" title="Keranjang">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cart-count">0</span>
                </div>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="#" onclick="showPage('products-page')"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="#"><i class="fas fa-percentage"></i> Promo Hari Ini</a></li>
                <li><a href="#"><i class="fas fa-truck"></i> Pengiriman</a></li>
                <li><a href="#"><i class="fas fa-map-marker-alt"></i> Lokasi Toko</a></li>
                <li><a href="#"><i class="fas fa-phone"></i> Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Products Page -->
        <div id="products-page" class="page active">
            <!-- Hero Banner -->
            <div class="hero-banner">
                <div class="hero-content">
                    <h1>Selamat Datang di Supermarket Felix</h1>
                    <p>Belanja kebutuhan sehari-hari dengan mudah, murah, dan terpercaya</p>
                    <div class="hero-buttons">
                        <button class="btn-hero btn-primary" onclick="scrollToProducts()">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </button>
                        <button class="btn-hero btn-secondary">
                            <i class="fas fa-tags"></i> Lihat Promo
                        </button>
                    </div>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="categories-section">
                <h2 class="section-title">Kategori Produk</h2>
                <div class="categories" id="categories">
                    <!-- Categories will be dynamically added -->
                </div>
            </div>

            <!-- Products Section -->
            <div id="products-section">
                <h2 class="section-title">Produk Pilihan</h2>
                <div class="products-header">
                    <div class="products-count" id="products-count">Menampilkan 0 produk</div>
                    <select class="sort-dropdown" id="sort-dropdown" onchange="sortProducts()">
                        <option value="default">Urutkan</option>
                        <option value="name-asc">Nama (A-Z)</option>
                        <option value="name-desc">Nama (Z-A)</option>
                        <option value="price-asc">Harga (Rendah ke Tinggi)</option>
                        <option value="price-desc">Harga (Tinggi ke Rendah)</option>
                    </select>
                </div>
                <div class="products-container" id="products-container">
                    <!-- Products will be dynamically added -->
                </div>
            </div>
        </div>

        <!-- Cart Page -->
        <div id="cart-page" class="page">
            <div class="cart-header">
                <h1>Keranjang Belanja Saya</h1>
                <button class="btn-hero btn-primary" onclick="showPage('products-page')">
                    <i class="fas fa-arrow-left"></i> Lanjut Belanja
                </button>
            </div>

            <div id="cart-content">
                <!-- Cart items will be dynamically added -->
            </div>
        </div>

        <!-- Checkout Page -->
        <div id="checkout-page" class="page">
            <h1 class="section-title">Checkout Pesanan</h1>
            
            <div class="checkout-container">
                <div class="checkout-form">
                    <h2>Informasi Pengiriman</h2>
                    <form id="checkout-form">
                        <div class="form-group">
                            <label for="name">Nama Lengkap *</label>
                            <input type="text" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Nomor Telepon *</label>
                            <input type="tel" id="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Alamat Lengkap *</label>
                            <textarea id="address" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="payment">Metode Pembayaran *</label>
                            <div class="payment-methods">
                                <div class="payment-method selected" data-payment="transfer">
                                    <i class="fas fa-university"></i>
                                    <p>Transfer Bank</p>
                                </div>
                                <div class="payment-method" data-payment="ewallet">
                                    <i class="fas fa-wallet"></i>
                                    <p>E-Wallet</p>
                                </div>
                                <div class="payment-method" data-payment="cod">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <p>Bayar di Tempat</p>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="place-order-btn">
                            <i class="fas fa-check-circle"></i> Proses Pembayaran
                        </button>
                    </form>
                </div>
                
                <div class="order-summary">
                    <h2 class="summary-title">Ringkasan Pesanan</h2>
                    <div id="order-summary-content">
                        <!-- Order summary will be dynamically added -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Page -->
        <div id="success-page" class="page">
            <div class="success-container">
                <i class="fas fa-check-circle"></i>
                <h2>Pesanan Anda Berhasil!</h2>
                <p>Terima kasih telah berbelanja di Supermarket Felix. Pesanan Anda sedang kami proses.</p>
                <div class="order-number">
                    Nomor Pesanan: <strong id="order-number">#FLX-12345</strong>
                </div>
                <p><strong>Estimasi Pengiriman:</strong> 2-3 hari kerja</p>
                <p><strong>Metode Pembayaran:</strong> <span id="payment-method">Transfer Bank</span></p>
                <button class="continue-shopping-btn" onclick="resetAndContinue()">
                    <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tentang Felix</h3>
                <p>Supermarket Felix adalah supermarket online terpercaya yang menyediakan berbagai kebutuhan sehari-hari dengan harga terjangkau dan kualitas terbaik.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Layanan Pelanggan</h3>
                <ul>
                    <li><a href="#">Bantuan</a></li>
                    <li><a href="#">Pengiriman</a></li>
                    <li><a href="#">Pengembalian</a></li>
                    <li><a href="#">Cara Pembayaran</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Kategori</h3>
                <ul>
                    <li><a href="#">Buah Segar</a></li>
                    <li><a href="#">Sayuran</a></li>
                    <li><a href="#">Daging & Seafood</a></li>
                    <li><a href="#">Minuman</a></li>
                    <li><a href="#">Snack & Makanan</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Kontak Kami</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 123, Jakarta</li>
                    <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                    <li><i class="fas fa-envelope"></i> info@supermarketfelix.com</li>
                    <li><i class="fas fa-clock"></i> Senin - Minggu: 08:00 - 22:00</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 Supermarket Felix. All rights reserved. | Privacy Policy | Terms of Service</p>
        </div>
    </footer>

    <!-- Notification -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notification-message">Item ditambahkan ke keranjang</span>
    </div>

    <script>
        // Data produk yang lebih lengkap
        const products = [
            // Buah-buahan
            { id: 1, name: 'Apel Fuji Import', price: 45000, category: 'buah', image: 'https://picsum.photos/seed/apel-fuji/300/200.jpg', description: 'Apel Fuji segar import dari Jepang', badge: 'new' },
            { id: 2, name: 'Pisang Ambon Lokal', price: 25000, category: 'buah', image: 'https://picsum.photos/seed/pisang-ambon/300/200.jpg', description: 'Pisang Ambon manis dan segar', badge: null },
            { id: 3, name: 'Jeruk Mandarin', price: 35000, category: 'buah', image: 'https://picsum.photos/seed/jeruk-mandarin/300/200.jpg', description: 'Jeruk Mandarin manis tanpa biji', badge: null },
            { id: 4, name: 'Semangka Merah', price: 28000, category: 'buah', image: 'https://picsum.photos/seed/semangka/300/200.jpg', description: 'Semangka merah manis dan segar', badge: null },
            { id: 5, name: 'Anggur Import', price: 85000, category: 'buah', image: 'https://picsum.photos/seed/anggur/300/200.jpg', description: 'Anggur import tanpa biji', badge: 'promo' },
            { id: 6, name: 'Mangga Harum Manis', price: 32000, category: 'buah', image: 'https://picsum.photos/seed/mangga/300/200.jpg', description: 'Mangga Harum Manis pilihan', badge: null },
            { id: 7, name: 'Strawberry Segar', price: 55000, category: 'buah', image: 'https://picsum.photos/seed/strawberry/300/200.jpg', description: 'Strawberry segar dari pegunungan', badge: 'new' },
            { id: 8, name: 'Alpukat Mentega', price: 22000, category: 'buah', image: 'https://picsum.photos/seed/alpukat/300/200.jpg', description: 'Alpukat mentega berkualitas', badge: null },
            
            // Sayuran
            { id: 9, name: 'Tomat Segar', price: 18000, category: 'sayur', image: 'https://picsum.photos/seed/tomat/300/200.jpg', description: 'Tomat merah segar organik', badge: null },
            { id: 10, name: 'Wortel Organik', price: 15000, category: 'sayur', image: 'https://picsum.photos/seed/wortel/300/200.jpg', description: 'Wortel organik dari petani lokal', badge: null },
            { id: 11, name: 'Bayam Hijau', price: 12000, category: 'sayur', image: 'https://picsum.photos/seed/bayam/300/200.jpg', description: 'Bayam hijau segar dan bergizi', badge: null },
            { id: 12, name: 'Brokoli Import', price: 28000, category: 'sayur', image: 'https://picsum.photos/seed/brokoli/300/200.jpg', description: 'Brokoli import berkualitas', badge: 'new' },
            { id: 13, name: 'Kentang Besar', price: 20000, category: 'sayur', image: 'https://picsum.photos/seed/kentang/300/200.jpg', description: 'Kentang besar berkualitas', badge: null },
            { id: 14, name: 'Bawang Merah', price: 35000, category: 'sayur', image: 'https://picsum.photos/seed/bawang-merah/300/200.jpg', description: 'Bawang merah lokal', badge: null },
            { id: 15, name: 'Bawang Putih', price: 38000, category: 'sayur', image: 'https://picsum.photos/seed/bawang-putih/300/200.jpg', description: 'Bawang putih kualitas super', badge: null },
            { id: 16, name: 'Cabai Merah', price: 42000, category: 'sayur', image: 'https://picsum.photos/seed/cabai/300/200.jpg', description: 'Cabai merah pedas segar', badge: null },
            
            // Daging & Seafood
            { id: 17, name: 'Daging Ayam Segar', price: 38000, category: 'daging', image: 'https://picsum.photos/seed/ayam-segar/300/200.jpg', description: 'Daging ayam segar tanpa pengawet', badge: null },
            { id: 18, name: 'Daging Sapi Premium', price: 150000, category: 'daging', image: 'https://picsum.photos/seed/sapi-premium/300/200.jpg', description: 'Daging sapi pilihan grade A', badge: 'promo' },
            { id: 19, name: 'Ikan Salmon Norwegia', price: 180000, category: 'daging', image: 'https://picsum.photos/seed/salmon/300/200.jpg', description: 'Salmon import dari Norwegia', badge: 'new' },
            { id: 20, name: 'Udang Segar', price: 95000, category: 'daging', image: 'https://picsum.photos/seed/udang-segar/300/200.jpg', description: 'Udang segar size besar', badge: null },
            { id: 21, name: 'Daging Kambing', price: 120000, category: 'daging', image: 'https://picsum.photos/seed/kambing/300/200.jpg', description: 'Daging kambing muda empuk', badge: null },
            { id: 22, name: 'Cumi-cumi Segar', price: 75000, category: 'daging', image: 'https://picsum.photos/seed/cumi/300/200.jpg', description: 'Cumi-cumi segar berkualitas', badge: null },
            { id: 23, name: 'Telur Ayam Kampung', price: 35000, category: 'daging', image: 'https://picsum.photos/seed/telur-kampung/300/200.jpg', description: 'Telur ayam kampung organik', badge: null },
            { id: 24, name: 'Ikan Lele Segar', price: 25000, category: 'daging', image: 'https://picsum.photos/seed/lele/300/200.jpg', description: 'Ikan lele segar dari kolam', badge: null },
            
            // Minuman
            { id: 25, name: 'Coca Cola 1.5L', price: 15000, category: 'minuman', image: 'https://picsum.photos/seed/coca-cola/300/200.jpg', description: 'Coca Cola botol 1.5 Liter', badge: null },
            { id: 26, name: 'Teh Botol Sosro', price: 8000, category: 'minuman', image: 'https://picsum.photos/seed/teh-botol/300/200.jpg', description: 'Teh botol original 630ml', badge: null },
            { id: 27, name: 'Air Mineral Aqua', price: 6000, category: 'minuman', image: 'https://picsum.photos/seed/aqua/300/200.jpg', description: 'Air mineral 600ml', badge: null },
            { id: 28, name: 'Susu Ultra Milk', price: 12000, category: 'minuman', image: 'https://picsum.photos/seed/ultra-milk/300/200.jpg', description: 'Susu UHT full cream 1L', badge: null },
            { id: 29, name: 'Jus Buah ABC', price: 10000, category: 'minuman', image: 'https://picsum.photos/seed/jus-abc/300/200.jpg', description: 'Jus buah mix 1L', badge: null },
            { id: 30, name: 'Kopi Kapal Api', price: 25000, category: 'minuman', image: 'https://picsum.photos/seed/kopi-kapal/300/200.jpg', description: 'Kopi sachet 10x23g', badge: null },
            { id: 31, name: 'Yogurt Cimory', price: 18000, category: 'minuman', image: 'https://picsum.photos/seed/yogurt-cimory/300/200.jpg', description: 'Yogurt drink 1L', badge: 'new' },
            { id: 32, name: 'Milo Aktif', price: 22000, category: 'minuman', image: 'https://picsum.photos/seed/milo/300/200.jpg', description: 'Milo aktif 1kg', badge: null },
            
            // Snack & Makanan
            { id: 33, name: 'Keripik Kentang Lays', price: 15000, category: 'snack', image: 'https://picsum.photos/seed/lays/300/200.jpg', description: 'Keripik kentang rasa original', badge: null },
            { id: 34, name: 'Coklat SilverQueen', price: 25000, category: 'snack', image: 'https://picsum.photos/seed/silverqueen/300/200.jpg', description: 'Coklat almond 65g', badge: null },
            { id: 35, name: 'Biskuit Roma Kelapa', price: 12000, category: 'snack', image: 'https://picsum.photos/seed/roma-kelapa/300/200.jpg', description: 'Biskuit kelapa 150g', badge: null },
            { id: 36, name: 'Permen Mentos', price: 10000, category: 'snack', image: 'https://picsum.photos/seed/mentos/300/200.jpg', description: 'Permen Mentos tube', badge: null },
            { id: 37, name: 'Mie Instant Indomie', price: 3000, category: 'snack', image: 'https://picsum.photos/seed/indomie/300/200.jpg', description: 'Mie instant goreng 85g', badge: 'promo' },
            { id: 38, name: 'Makaroni Belut', price: 8000, category: 'snack', image: 'https://picsum.photos/seed/makaroni/300/200.jpg', description: 'Makaroni pedas level 10', badge: null },
            { id: 39, name: 'Wafer Tango', price: 14000, category: 'snack', image: 'https://picsum.photos/seed/tango/300/200.jpg', description: 'Wafer coklat 140g', badge: null },
            { id: 40, name: 'Chiki Balls', price: 12000, category: 'snack', image: 'https://picsum.photos/seed/chiki/300/200.jpg', description: 'Chiki balls rasa keju', badge: null },
            
            // Susu & Olahan
            { id: 41, name: 'Keju Kraft', price: 28000, category: 'susu', image: 'https://picsum.photos/seed/keju-kraft/300/200.jpg', description: 'Keju cheddar 170g', badge: null },
            { id: 42, name: 'Butter Anchor', price: 35000, category: 'susu', image: 'https://picsum.photos/seed/butter/300/200.jpg', description: 'Butter 200g', badge: null },
            { id: 43, name: 'Susu Bendera', price: 18000, category: 'susu', image: 'https://picsum.photos/seed/susu-bendera/300/200.jpg', description: 'Susu bubuk full cream 400g', badge: null },
            { id: 44, name: 'Susu Dancow', price: 45000, category: 'susu', image: 'https://picsum.photos/seed/dancow/300/200.jpg', description: 'Susu bubuk 1+ 800g', badge: null },
            { id: 45, name: 'Mayones Maestro', price: 22000, category: 'susu', image: 'https://picsum.photos/seed/mayones/300/200.jpg', description: 'Mayones 260ml', badge: null },
            { id: 46, name: 'Susu Kental Manis', price: 12000, category: 'susu', image: 'https://picsum.photos/seed/skm/300/200.jpg', description: 'Susu kental manis 370g', badge: null },
            { id: 47, name: 'Keju Prochiz', price: 20000, category: 'susu', image: 'https://picsum.photos/seed/prochiz/300/200.jpg', description: 'Keju slice 170g', badge: null },
            { id: 48, name: 'Whipping Cream', price: 32000, category: 'susu', image: 'https://picsum.photos/seed/whipping/300/200.jpg', description: 'Whipping cream 250ml', badge: null },
            
            // Bumbu & Bahan Masakan
            { id: 49, name: 'Minyak Goreng Bimoli', price: 28000, category: 'bumbu', image: 'https://picsum.photos/seed/minyak-bimoli/300/200.jpg', description: 'Minyak goreng 2L', badge: null },
            { id: 50, name: 'Gula Pasir Gulaku', price: 15000, category: 'bumbu', image: 'https://picsum.photos/seed/gula/300/200.jpg', description: 'Gula pasir 1kg', badge: null },
            { id: 51, name: 'Garam Halus', price: 8000, category: 'bumbu', image: 'https://picsum.photos/seed/garam/300/200.jpg', description: 'Garam halus 500g', badge: null },
            { id: 52, name: 'Kecap Manis Bango', price: 18000, category: 'bumbu', image: 'https://picsum.photos/seed/bango/300/200.jpg', description: 'Kecap manis 620ml', badge: null },
            { id: 53, name: 'Saus Tomat ABC', price: 12000, category: 'bumbu', image: 'https://picsum.photos/seed/saus-tomat/300/200.jpg', description: 'Saus tomat 335ml', badge: null },
            { id: 54, name: 'Tepung Terigu Segitiga', price: 12000, category: 'bumbu', image: 'https://picsum.photos/seed/terigu/300/200.jpg', description: 'Tepung terigu 1kg', badge: null },
            { id: 55, name: 'Merica Bubuk', price: 15000, category: 'bumbu', image: 'https://picsum.photos/seed/merica/300/200.jpg', description: 'Merica bubuk 50g', badge: null },
            { id: 56, name: 'Penyedap Royco', price: 8000, category: 'bumbu', image: 'https://picsum.photos/seed/royco/300/200.jpg', description: 'Penyedap rasa ayam 230g', badge: null }
        ];

        // Kategori produk
        const categories = [
            { id: 'all', name: 'Semua Produk', icon: 'fas fa-th' },
            { id: 'buah', name: 'Buah Segar', icon: 'fas fa-apple-alt' },
            { id: 'sayur', name: 'Sayuran', icon: 'fas fa-carrot' },
            { id: 'daging', name: 'Daging & Seafood', icon: 'fas fa-fish' },
            { id: 'minuman', name: 'Minuman', icon: 'fas fa-glass-water' },
            { id: 'snack', name: 'Snack & Makanan', icon: 'fas fa-cookie' },
            { id: 'susu', name: 'Susu & Olahan', icon: 'fas fa-cheese' },
            { id: 'bumbu', name: 'Bumbu Masakan', icon: 'fas fa-pepper-hot' }
        ];

        // State aplikasi
        let cart = [];
        let currentFilter = 'all';
        let selectedPayment = 'transfer';
        let filteredProducts = [...products];

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            renderCategories();
            renderProducts('all');
            setupEventListeners();
            updateCartUI();
        });

        // Setup event listeners
        function setupEventListeners() {
            // Payment method selection
            document.querySelectorAll('.payment-method').forEach(method => {
                method.addEventListener('click', function() {
                    document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedPayment = this.dataset.payment;
                });
            });

            // Checkout form submission
            document.getElementById('checkout-form').addEventListener('submit', function(e) {
                e.preventDefault();
                processOrder();
            });

            // Search on enter key
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchProducts();
                }
            });
        }

        // Render kategori
        function renderCategories() {
            const categoriesContainer = document.getElementById('categories');
            categoriesContainer.innerHTML = '';
            
            categories.forEach(category => {
                const categoryCard = document.createElement('div');
                categoryCard.className = `category-card ${category.id === currentFilter ? 'active' : ''}`;
                categoryCard.onclick = () => filterProducts(category.id);
                categoryCard.innerHTML = `
                    <div class="category-icon">
                        <i class="${category.icon}"></i>
                    </div>
                    <div class="category-name">${category.name}</div>
                `;
                categoriesContainer.appendChild(categoryCard);
            });
        }

        // Render produk
        function renderProducts(category) {
            const productsContainer = document.getElementById('products-container');
            productsContainer.innerHTML = '';
            
            filteredProducts = category === 'all' 
                ? [...products]
                : products.filter(product => product.category === category);
            
            updateProductsCount();
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    ${product.badge ? `<span class="product-badge ${product.badge}">${product.badge === 'new' ? 'Baru' : 'Promo'}</span>` : ''}
                    <img src="${product.image}" alt="${product.name}" class="product-img">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">
                                Rp ${product.price.toLocaleString('id-ID')}
                                ${product.badge === 'promo' ? `<span class="old-price">Rp ${Math.floor(product.price * 1.3).toLocaleString('id-ID')}</span>` : ''}
                            </div>
                            <button class="add-to-cart" onclick="addToCart(${product.id})">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Filter produk
        function filterProducts(category) {
            currentFilter = category;
            
            // Update active category
            document.querySelectorAll('.category-card').forEach(card => {
                card.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
            
            // Render filtered products
            renderProducts(category);
        }

        // Search produk
        function searchProducts() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            
            if (searchTerm === '') {
                renderProducts(currentFilter);
                return;
            }
            
            filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm) ||
                product.description.toLowerCase().includes(searchTerm)
            );
            
            const productsContainer = document.getElementById('products-container');
            productsContainer.innerHTML = '';
            
            updateProductsCount();
            
            if (filteredProducts.length === 0) {
                productsContainer.innerHTML = `
                    <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                        <i class="fas fa-search" style="font-size: 3rem; color: var(--gray); margin-bottom: 1rem;"></i>
                        <h3>Produk tidak ditemukan</h3>
                        <p>Coba kata kunci lain atau lihat kategori lainnya</p>
                    </div>
                `;
                return;
            }
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    ${product.badge ? `<span class="product-badge ${product.badge}">${product.badge === 'new' ? 'Baru' : 'Promo'}</span>` : ''}
                    <img src="${product.image}" alt="${product.name}" class="product-img">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">
                                Rp ${product.price.toLocaleString('id-ID')}
                                ${product.badge === 'promo' ? `<span class="old-price">Rp ${Math.floor(product.price * 1.3).toLocaleString('id-ID')}</span>` : ''}
                            </div>
                            <button class="add-to-cart" onclick="addToCart(${product.id})">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Sort produk
        function sortProducts() {
            const sortValue = document.getElementById('sort-dropdown').value;
            
            switch(sortValue) {
                case 'name-asc':
                    filteredProducts.sort((a, b) => a.name.localeCompare(b.name));
                    break;
                case 'name-desc':
                    filteredProducts.sort((a, b) => b.name.localeCompare(a.name));
                    break;
                case 'price-asc':
                    filteredProducts.sort((a, b) => a.price - b.price);
                    break;
                case 'price-desc':
                    filteredProducts.sort((a, b) => b.price - a.price);
                    break;
                default:
                    filteredProducts = currentFilter === 'all' 
                        ? [...products]
                        : products.filter(product => product.category === currentFilter);
            }
            
            // Re-render products
            const productsContainer = document.getElementById('products-container');
            productsContainer.innerHTML = '';
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    ${product.badge ? `<span class="product-badge ${product.badge}">${product.badge === 'new' ? 'Baru' : 'Promo'}</span>` : ''}
                    <img src="${product.image}" alt="${product.name}" class="product-img">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">
                                Rp ${product.price.toLocaleString('id-ID')}
                                ${product.badge === 'promo' ? `<span class="old-price">Rp ${Math.floor(product.price * 1.3).toLocaleString('id-ID')}</span>` : ''}
                            </div>
                            <button class="add-to-cart" onclick="addToCart(${product.id})">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Update products count
        function updateProductsCount() {
            const productsCount = document.getElementById('products-count');
            productsCount.textContent = `Menampilkan ${filteredProducts.length} produk`;
        }

        // Scroll to products section
        function scrollToProducts() {
            document.getElementById('products-section').scrollIntoView({ behavior: 'smooth' });
        }

        // Tambah produk ke keranjang
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            
            // Show loading
            showLoading();
            
            setTimeout(() => {
                // Cek apakah produk sudah ada di keranjang
                const existingItem = cart.find(item => item.id === productId);
                
                if (existingItem) {
                    existingItem.quantity++;
                } else {
                    cart.push({
                        ...product,
                        quantity: 1
                    });
                }
                
                updateCartUI();
                showNotification(`${product.name} ditambahkan ke keranjang`, 'success');
                hideLoading();
            }, 500);
        }

        // Update UI keranjang
        function updateCartUI() {
            // Update cart count
            const cartCount = document.getElementById('cart-count');
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
            
            // Update cart content
            renderCartItems();
        }

        // Render item di keranjang
        function renderCartItems() {
            const cartContent = document.getElementById('cart-content');
            
            if (cart.length === 0) {
                cartContent.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <h2>Keranjang Belanja Kosong</h2>
                        <p>Belum ada produk di keranjang Anda</p>
                        <button class="btn-hero btn-primary" onclick="showPage('products-page')" style="margin-top: 1rem;">
                            <i class="fas fa-arrow-left"></i> Lanjut Belanja
                        </button>
                    </div>
                `;
                return;
            }
            
            let cartHTML = '<div class="cart-items">';
            
            cart.forEach(item => {
                cartHTML += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                            <span class="quantity-display">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        </div>
                        <button class="cart-item-remove" onclick="removeFromCart(${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
            });
            
            cartHTML += '</div>';
            
            // Add cart summary
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const tax = subtotal * 0.1; // 10% tax
            const shipping = 15000; // Flat shipping fee
            const total = subtotal + tax + shipping;
            
            cartHTML += `
                <div class="cart-summary">
                    <h3 class="summary-title">Ringkasan Belanja</h3>
                    <div class="summary-row">
                        <span>Subtotal (${cart.reduce((total, item) => total + item.quantity, 0)} barang):</span>
                        <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="summary-row">
                        <span>Pajak (10%):</span>
                        <span>Rp ${tax.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="summary-row">
                        <span>Biaya Pengiriman:</span>
                        <span>Rp ${shipping.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Pembayaran:</span>
                        <span>Rp ${total.toLocaleString('id-ID')}</span>
                    </div>
                    <button class="checkout-btn" onclick="showPage('checkout-page')">
                        <i class="fas fa-credit-card"></i> Proses Checkout
                    </button>
                </div>
            `;
            
            cartContent.innerHTML = cartHTML;
        }

        // Update quantity item di keranjang
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            
            if (item) {
                item.quantity += change;
                
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                } else {
                    updateCartUI();
                }
            }
        }

        // Hapus item dari keranjang
        function removeFromCart(productId) {
            const item = cart.find(item => item.id === productId);
            cart = cart.filter(item => item.id !== productId);
            updateCartUI();
            showNotification(`${item.name} dihapus dari keranjang`, 'info');
        }

        // Tampilkan halaman
        function showPage(pageId) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            
            // Show selected page
            document.getElementById(pageId).classList.add('active');
            
            // Update order summary when showing checkout page
            if (pageId === 'checkout-page') {
                updateOrderSummary();
            }
        }

        // Update ringkasan pesanan di halaman checkout
        function updateOrderSummary() {
            const orderSummaryContent = document.getElementById('order-summary-content');
            
            if (cart.length === 0) {
                orderSummaryContent.innerHTML = '<p>Keranjang belanja kosong</p>';
                return;
            }
            
            let summaryHTML = '';
            let subtotal = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                
                summaryHTML += `
                    <div class="summary-row">
                        <span>${item.name} x${item.quantity}</span>
                        <span>Rp ${itemTotal.toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            
            const tax = subtotal * 0.1; // 10% tax
            const shipping = 15000; // Flat shipping fee
            const total = subtotal + tax + shipping;
            
            summaryHTML += `
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-row">
                    <span>Pajak (10%):</span>
                    <span>Rp ${tax.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-row">
                    <span>Biaya Pengiriman:</span>
                    <span>Rp ${shipping.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>Rp ${total.toLocaleString('id-ID')}</span>
                </div>
            `;
            
            orderSummaryContent.innerHTML = summaryHTML;
        }

        // Proses pesanan
        function processOrder() {
            // Show loading
            showLoading();
            
            setTimeout(() => {
                // Generate random order number
                const orderNumber = '#FLX-' + Math.floor(Math.random() * 100000);
                document.getElementById('order-number').textContent = orderNumber;
                
                // Update payment method display
                const paymentMethods = {
                    'transfer': 'Transfer Bank',
                    'ewallet': 'E-Wallet',
                    'cod': 'Bayar di Tempat (COD)'
                };
                document.getElementById('payment-method').textContent = paymentMethods[selectedPayment];
                
                // Show success page
                showPage('success-page');
                
                // Reset cart
                cart = [];
                updateCartUI();
                
                // Hide loading
                hideLoading();
                
                // Show notification
                showNotification('Pesanan berhasil diproses!', 'success');
            }, 2000);
        }

        // Reset dan lanjut belanja
        function resetAndContinue() {
            // Reset form
            document.getElementById('checkout-form').reset();
            
            // Show products page
            showPage('products-page');
        }

        // Tampilkan notifikasi
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notification-message');
            const notificationIcon = notification.querySelector('i');
            
            // Set message
            notificationMessage.textContent = message;
            
            // Set icon and class based on type
            notification.className = 'notification ' + type;
            if (type === 'success') {
                notificationIcon.className = 'fas fa-check-circle';
            } else if (type === 'error') {
                notificationIcon.className = 'fas fa-exclamation-circle';
            } else if (type === 'info') {
                notificationIcon.className = 'fas fa-info-circle';
            }
            
            // Show notification
            notification.classList.add('show');
            
            // Hide after 3 seconds
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Show loading
        function showLoading() {
            document.getElementById('loading').classList.add('show');
        }

        // Hide loading
        function hideLoading() {
            document.getElementById('loading').classList.remove('show');
        }
    </script>
</body>
</html>