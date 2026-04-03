<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Watch Shop</title>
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

    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-5">Giỏ hàng của bạn</h2>

            <?php if (empty($cartItems)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                    <h4>Giỏ hàng của bạn đang trống</h4>
                    <a href="<?= BASE_URL ?>?controller=user&action=products" class="btn btn-primary btn-custom mt-3">
                        Tiếp tục mua sắm
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['name']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</td>
                                    <td><?= number_format($item['subtotal'], 0, ',', '.') ?> VNĐ</td>
                                    <td>
                                        <a href="<?= BASE_URL ?>?controller=user&action=removeCartItem&id=<?= $item['id'] ?>"
                                            class="btn btn-danger btn-sm btn-custom">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <h4 class="mb-0">Tổng tiền: <strong class="text-danger"><?= number_format($total, 0, ',', '.') ?> VNĐ</strong></h4>
                    <div>
                        <a href="<?= BASE_URL ?>?controller=user&action=products" class="btn btn-outline-secondary btn-custom me-3">
                            Tiếp tục mua sắm
                        </a>
                        <a href="#" class="btn btn-success btn-custom">Thanh toán</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

</body>

</html>