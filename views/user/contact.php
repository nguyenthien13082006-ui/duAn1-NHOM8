<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Watch Shop</title>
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
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="section-title text-center mb-5">Liên Hệ Với Chúng Tôi</h2>

                    <div class="contact-form">
                        <form>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Họ và tên</label>
                                    <input type="text" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tiêu đề</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Nội dung tin nhắn</label>
                                <textarea class="form-control" rows="6" required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-custom">
                                    <i class="fas fa-paper-plane me-2"></i>Gửi tin nhắn
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>

</html>