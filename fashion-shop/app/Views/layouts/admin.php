<?php
$uri      = uri_string();   // ví dụ: "admin/products"
$fullName = session('fullName') ?? 'Admin';
$initial  = mb_strtoupper(mb_substr($fullName, 0, 1));
$roleText = session('role') === 'admin' ? 'Quản trị viên' : 'Người dùng';

$menu = [
    ['admin', 'bi-speedometer2', 'Tổng quan'],
    'Bán hàng',
    ['admin/orders',   'bi-receipt',     'Đơn hàng'],
    ['admin/vouchers', 'bi-ticket-perforated', 'Voucher'],
    'Sản phẩm',
    ['admin/products',   'bi-bag',        'Sản phẩm'],
    ['admin/categories', 'bi-diagram-3',  'Danh mục'],
    ['admin/sizes',      'bi-rulers',     'Size'],
    ['admin/colors',     'bi-palette',    'Màu sắc'],
    'Kho hàng',
    ['admin/suppliers', 'bi-truck',      'Nhà cung cấp'],
    ['admin/imports',   'bi-box-arrow-in-down', 'Nhập hàng'],
    ['admin/inventory', 'bi-boxes',      'Tồn kho'],
    'Hệ thống',
    ['admin/users', 'bi-people', 'Người dùng'],
];

$isActive = static fn (string $path) => $path === 'admin'
    ? $uri === 'admin'
    : ($uri === $path || str_starts_with($uri, $path . '/'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> | Quản trị</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .admin-sidebar {
            width: 260px; position: fixed; top: 0; bottom: 0; left: 0;
            z-index: 1040; overflow-y: auto; transition: transform .25s ease;
        }
        .admin-main { margin-left: 260px; min-height: 100vh; }
        .admin-sidebar .nav-link { color: rgba(255,255,255,.75); border-radius: .5rem; padding: .55rem .85rem; }
        .admin-sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
        .admin-sidebar .nav-link.active { color: #fff; background: var(--bs-primary); }
        .sidebar-heading { font-size: .72rem; letter-spacing: .08em; text-transform: uppercase; color: rgba(255,255,255,.45); }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1039; }
        .avatar { width: 38px; height: 38px; }

        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: none; }
            .admin-sidebar.show ~ .sidebar-backdrop { display: block; }
            .admin-main { margin-left: 0; }
        }
    </style>
</head>
<body class="bg-light">

<!-- SIDEBAR -->
<aside class="admin-sidebar bg-dark text-white d-flex flex-column p-3" id="adminSidebar">
    <a href="<?= site_url('admin') ?>" class="d-flex align-items-center text-white text-decoration-none mb-3 px-2">
        <i class="bi bi-shop fs-4 me-2"></i>
        <span class="fs-5 fw-bold">Fashion Shop</span>
    </a>
    <hr class="border-secondary mt-0">

    <ul class="nav nav-pills flex-column gap-1">
        <?php foreach ($menu as $item): ?>
            <?php if (is_string($item)): ?>
                <li class="sidebar-heading px-2 pt-3 pb-1"><?= esc($item) ?></li>
            <?php else: [$path, $icon, $label] = $item; ?>
                <li class="nav-item">
                    <a href="<?= site_url($path) ?>" class="nav-link <?= $isActive($path) ? 'active' : '' ?>">
                        <i class="bi <?= $icon ?> me-2"></i><?= esc($label) ?>
                    </a>
                </li>
            <?php endif ?>
        <?php endforeach ?>
    </ul>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="admin-main d-flex flex-column">

    <!-- HEADER -->
    <header class="bg-white border-bottom sticky-top">
        <div class="d-flex align-items-center justify-content-between px-3 px-lg-4 py-2">
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary d-lg-none me-3" id="sidebarToggle" type="button" aria-label="Mở menu">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0"><?= $this->renderSection('title') ?></h5>
            </div>

            <!-- Thông tin người dùng + dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-semibold">
                        <?= esc($initial) ?>
                    </span>
                    <span class="d-none d-sm-block text-start lh-sm mx-2">
                        <span class="fw-semibold d-block"><?= esc($fullName) ?></span>
                        <small class="text-muted"><?= esc($roleText) ?></small>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">Xin chào, <?= esc($fullName) ?></h6></li>
                    <li><a class="dropdown-item" href="<?= site_url('admin/profile') ?>">
                        <i class="bi bi-person me-2"></i>Thông tin cá nhân</a></li>
                    <li><a class="dropdown-item" href="<?= site_url('admin/change-password') ?>">
                        <i class="bi bi-key me-2"></i>Đổi mật khẩu</a></li>
                    <li><a class="dropdown-item" href="<?= site_url('/') ?>" target="_blank">
                        <i class="bi bi-box-arrow-up-right me-2"></i>Trang chủ</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="flex-grow-1 p-3 p-lg-4">
        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc(session('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>
        <?php if (session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= esc(session('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- <footer class="text-center text-muted small py-3 border-top bg-white">
        &copy; <?= date('Y') ?> Fashion Shop
    </footer> -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar  = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    document.getElementById('sidebarToggle').addEventListener('click', () => sidebar.classList.toggle('show'));
    backdrop.addEventListener('click', () => sidebar.classList.remove('show'));
</script>
<?= $this->renderSection('scripts', true) ?>
</body>
</html>