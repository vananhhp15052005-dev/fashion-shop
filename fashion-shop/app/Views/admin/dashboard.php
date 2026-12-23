<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Trang quản trị<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h3 class="mb-4">Tổng quan</h3>

<div class="row g-3">
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Khách hàng</div>
            <div class="fs-3 fw-bold"><?= esc($totalUsers) ?></div>
        </div></div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Sản phẩm</div>
            <div class="fs-3 fw-bold"><?= esc($totalProducts) ?></div>
        </div></div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Đơn hàng (chờ xử lý: <?= esc($pendingOrders) ?>)</div>
            <div class="fs-3 fw-bold"><?= esc($totalOrders) ?></div>
        </div></div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Doanh thu</div>
            <div class="fs-3 fw-bold"><?= number_format((float) $revenue, 0, ',', '.') ?> đ</div>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>