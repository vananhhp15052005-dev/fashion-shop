<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> | Fashion Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">Fashion Shop</a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <?php if (session('isLoggedIn')): ?>
                    <span class="text-muted">Xin chào, <?= esc(session('fullName')) ?></span>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('logout') ?>">Đăng xuất</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm" href="<?= site_url('login') ?>">Đăng nhập</a>
                    <a class="btn btn-primary btn-sm" href="<?= site_url('register') ?>">Đăng ký</a>
                <?php endif ?>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if (session('success')): ?>
            <div class="alert alert-success"><?= esc(session('success')) ?></div>
        <?php endif ?>
        <?php if (session('error')): ?>
            <div class="alert alert-danger"><?= esc(session('error')) ?></div>
        <?php endif ?>

        <?= $this->renderSection('content') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>