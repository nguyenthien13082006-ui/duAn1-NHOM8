<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thương hiệu - Watch Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border: 1px solid #eee;
            border-radius: 0;
            padding: 30px 10px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .card:hover {
            background-color: #1a2530;
            color: #fff;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .btn-primary {
            background-color: transparent;
            border: 1px solid #c5a059;
            color: #c5a059;
            border-radius: 0;
        }

        .card:hover .btn-primary {
            background-color: #c5a059;
            color: #fff;
        }
    </style>
</head>

<body>
    <?php include PATH_ROOT . '/views/components/navbar.php'; ?>

    <section class="py-5 bg-light" style="min-height: 80vh;">
        <div class="container">
            <h2 class="section-title">Thương Hiệu Đồng Hồ</h2>

            <div class="row g-4">
                <?php foreach ($brands as $brand): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="brand-card p-5 text-center shadow-sm bg-white">
                            <div class="mb-4">
                                <i class="fas fa-award fa-4x" style="color: var(--accent-gold);"></i>
                            </div>
                            <h3 class="mb-3"><?= htmlspecialchars($brand['name']) ?></h3>
                            <p class="text-muted mb-4">Khám phá bộ sưu tập đẳng cấp từ thương hiệu danh tiếng toàn cầu.</p>
                            <a href="<?= BASE_URL ?>?controller=user&action=productsByCategory&id=<?= $brand['id'] ?>"
                                class="btn btn-outline-primary btn-custom px-4">
                                Xem tất cả sản phẩm
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</body>

</html>