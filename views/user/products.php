<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm - Watch Shop</title>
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

    <?php include PATH_ROOT . '/views/components/navbar.php'; ?>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Tất Cả Sản Phẩm</h2>

            <!-- Bộ lọc -->
            <div class="filter-card mb-5">
                <form method="GET" action="">
                    <input type="hidden" name="controller" value="user">
                    <input type="hidden" name="action" value="products">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-bold">Lọc theo danh mục</label>
                            <select name="id" id="category" class="form-select" onchange="this.form.submit()">
                                <option value="">Tất cả sản phẩm</option>
                                <?php
                                $categories = (new Category())->getAll();
                                foreach ($categories as $cat):
                                    $selected = (isset($_GET['id']) && $_GET['id'] == $cat['id']) ? 'selected' : '';
                                ?>
                                    <option value="<?= $cat['id'] ?>" <?= $selected ?>><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product-card">
                            <div class="position-relative overflow-hidden">
                                <img src="<?= BASE_URL . (strpos($product['image'], 'http') === 0 ? $product['image'] : '/uploads/' . htmlspecialchars($product['image'])) ?>"
                                    class="card-img-top product-image"
                                    alt="<?= htmlspecialchars($product['name']) ?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="product-title card-title"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="text-muted small"><?= htmlspecialchars($product['category_name'] ?? 'Chưa phân loại') ?></p>
                                <p class="product-price"><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</p>

                                <div class="mt-auto pt-3">
                                    <a href="<?= BASE_URL ?>?controller=user&action=detail&id=<?= $product['id'] ?>"
                                        class="btn btn-primary btn-custom btn-sm me-2">
                                        <i class="fas fa-eye"></i> Chi tiết
                                    </a>
                                    <a href="<?= BASE_URL ?>?controller=user&action=addToCart&id=<?= $product['id'] ?>"
                                        class="btn btn-outline-primary btn-custom btn-sm">
                                        <i class="fas fa-cart-plus"></i> Thêm giỏ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($products)): ?>
                <div class="text-center py-5">
                    <h4>Không tìm thấy sản phẩm nào.</h4>
                </div>
            <?php endif; ?>
        </div>
    </section>

</body>

</html>