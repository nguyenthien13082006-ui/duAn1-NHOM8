<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>">
            <i class="fas fa-clock me-2"></i>WATCH SHOP
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>?controller=user&action=products">Sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>?controller=user&action=brands">Thương hiệu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>?controller=user&action=contact">Liên hệ</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <a href="<?= BASE_URL ?>?controller=user&action=cart" class="btn btn-outline-dark position-relative me-3">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">0</span>
                </a>
                <a href="?controller=auth&action=loginPage" class="btn btn-dark">ĐĂNG NHẬP</a>
            </div>
        </div>
    </div>
</nav>