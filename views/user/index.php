<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watch Shop - Đồng hồ chính hãng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* 1. Định nghĩa màu sắc & Font chữ (Watch Shop Style) */
        :root {
            --primary-dark: #1a1a1a;
            /* Đen chủ đạo */
            --accent-gold: #c5a059;
            /* Vàng đồng sang trọng */
            --bg-light: #f8f9fa;
            --text-gray: #6c757d;
        }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--primary-dark);
            background-color: #fff;
        }

        h1,
        h2,
        h3,
        .navbar-brand,
        .product-title,
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* 2. Đồng bộ Nút (Buttons) */
        .btn-custom {
            border-radius: 0 !important;
            /* Vuông vức cho sang trọng */
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .btn-primary:hover {
            background-color: var(--accent-gold) !important;
            border-color: var(--accent-gold) !important;
        }

        .btn-outline-primary {
            color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-dark) !important;
            color: #fff !important;
        }

        /* 3. Đồng bộ Card sản phẩm & Thương hiệu */
        .product-card,
        .brand-card {
            border: none !important;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
        }

        .product-card:hover,
        .brand-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            height: 280px;
            object-fit: cover;
        }

        .product-price {
            color: var(--accent-gold);
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* 4. Tiêu đề mục (Section Title) */
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 40px;
            text-align: center;
        }

        .section-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 2px;
            background-color: var(--accent-gold);
        }

        /* 5. Navbar & Footer Custom */
        .navbar {
            border-bottom: 1px solid #eee;
        }

        .footer {
            background-color: var(--primary-dark);
            color: #fff;
            padding: 60px 0 20px;
        }

        .footer a {
            color: #bbb;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer a:hover {
            color: var(--accent-gold);
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand text-dark" href="<?= BASE_URL ?>">
                <i class="fas fa-clock me-2"></i>Watch Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= BASE_URL ?>">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>?controller=user&action=products">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>?controller=user&action=brands">Thương hiệu</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>?controller=user&action=contact">Liên hệ</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="#" class="btn btn-outline-secondary me-2"><i class="fas fa-search"></i></a>
                    <a href="<?= BASE_URL ?>?controller=user&action=cart" class="btn btn-outline-secondary position-relative me-3">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">0</span>
                    </a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user']['email']) ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Tài khoản</a></li>
                                <li><a class="dropdown-item" href="?act=logout">Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="?controller=auth&action=loginPage" class="btn btn-primary btn-custom">Đăng nhập</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Đồng Hồ Chính Hãng</h1>
                    <p class="hero-subtitle">Khám phá bộ sưu tập đồng hồ cao cấp từ những thương hiệu danh tiếng thế giới. Chất lượng vượt trội – Giá trị đích thực.</p>
                    <a href="#products" class="btn btn-light btn-lg btn-custom me-3">
                        <i class="fas fa-shopping-bag me-2"></i>Xem sản phẩm
                    </a>
                    <a href="#about" class="btn btn-outline-light btn-lg btn-custom">Tìm hiểu thêm</a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Luxury Watch" class="img-fluid rounded-circle shadow" style="max-width: 420px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Danh Mục Sản Phẩm</h2>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="category-card">
                        <div class="category-icon"><i class="fas fa-crown"></i></div>
                        <h5>Đồng Hồ Nam</h5>
                        <p>Phong cách mạnh mẽ & lịch lãm</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="category-card">
                        <div class="category-icon"><i class="fas fa-gem"></i></div>
                        <h5>Đồng Hồ Nữ</h5>
                        <p>Tinh tế & sang trọng</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="category-card">
                        <div class="category-icon"><i class="fas fa-star"></i></div>
                        <h5>Cao Cấp</h5>
                        <p>Limited Edition</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="category-card">
                        <div class="category-icon"><i class="fas fa-tools"></i></div>
                        <h5>Phụ Kiện</h5>
                        <p>Dây đồng hồ, hộp, dụng cụ</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="products" class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Sản Phẩm Nổi Bật</h2>
            <div class="row g-4">
                <?php
                $featuredProducts = array_slice($products ?? [], 0, 8);
                foreach ($featuredProducts as $product):
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product-card h-100">
                            <div class="position-relative overflow-hidden">
                                <img src="<?= !empty($product['image']) ? BASE_URL . '/uploads/' . htmlspecialchars($product['image']) : 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' ?>"
                                    class="card-img-top product-image" alt="<?= htmlspecialchars($product['name']) ?>">
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-danger">Hot</span>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="product-title"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="text-muted small"><?= htmlspecialchars($product['category_name'] ?? 'Chưa phân loại') ?></p>
                                <p class="product-price"><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</p>
                                <div class="mt-auto pt-3">
                                    <a href="<?= BASE_URL ?>?controller=user&action=detail&id=<?= $product['id'] ?>" class="btn btn-primary btn-custom btn-sm me-2">
                                        <i class="fas fa-eye"></i> Xem
                                    </a>
                                    <a href="<?= BASE_URL ?>?controller=user&action=addToCart&id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-custom btn-sm">
                                        <i class="fas fa-cart-plus"></i> Thêm
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($products) && count($products) > 8): ?>
                <div class="text-center mt-5">
                    <a href="<?= BASE_URL ?>?controller=user&action=products" class="btn btn-primary btn-lg btn-custom">
                        Xem tất cả sản phẩm <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Tại Sao Chọn Watch Shop?</h2>
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5>Bảo Hành Chính Hãng</h5>
                    <p>Bảo hành lên đến 5 năm</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                    <h5>Miễn Phí Vận Chuyển</h5>
                    <p>Toàn quốc với đơn hàng trên 2 triệu</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                    <h5>Hỗ Trợ 24/7</h5>
                    <p>Đội ngũ tư vấn nhiệt tình</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h5 class="mb-3"><i class="fas fa-clock me-2"></i>Watch Shop</h5>
                    <p>Đồng hồ chính hãng – Chất lượng cao – Giá trị bền vững.</p>
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h6 class="mb-3">Sản phẩm</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Đồng hồ nam</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Đồng hồ nữ</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Đồng hồ cao cấp</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6 class="mb-3">Hỗ trợ</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Chính sách bảo hành</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Chính sách đổi trả</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Hướng dẫn mua hàng</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="mb-3">Liên hệ</h6>
                    <p><i class="fas fa-map-marker-alt me-2"></i>123 Đường ABC, Quận 1, TP. Hồ Chí Minh</p>
                    <p><i class="fas fa-phone me-2"></i>1900 123 456</p>
                    <p><i class="fas fa-envelope me-2"></i>info@watchshop.com</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> Watch Shop. Tất cả quyền được bảo lưu.</p>
            </div>
        </div>
    </footer>

</body>

</html>