<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Đơn hàng #<?= $order['id'] ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $money = static fn ($n) => number_format((float) $n, 0, ',', '.') . '₫'; ?>
<?php [$text, $color] = $config->statuses[$order['status']] ?? $config->statuses['pending']; ?>

<nav aria-label="breadcrumb" class="d-print-none">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item"><a href="<?= site_url('admin/orders') ?>" class="text-decoration-none">Đơn hàng</a></li>
        <li class="breadcrumb-item active" aria-current="page">#<?= $order['id'] ?></li>
    </ol>
</nav>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach ?>
    </div>
<?php endif ?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Đơn hàng #<?= $order['id'] ?> <span class="badge text-bg-<?= $color ?> fs-6"><?= $text ?></span></h4>
    <div class="d-flex flex-wrap gap-2 d-print-none">
        <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>In đơn</button>
        <?php foreach ($config->next[$order['status']] ?? [] as $to): ?>
            <form method="post" action="<?= site_url('admin/orders/status/' . $order['id']) ?>"
                <?php if ($to === 'cancelled'): ?>onsubmit="return confirm('Hủy đơn này? Hàng sẽ được cộng lại vào kho.')"
                <?php elseif ($to === 'completed'): ?>onsubmit="return confirm('Xác nhận khách đã nhận hàng?')"<?php endif ?>>
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="<?= $to ?>">
                <button class="btn btn-<?= $to === 'cancelled' ? 'outline-danger' : 'primary' ?>">
                    <?= ['confirmed' => 'Xác nhận đơn', 'shipping' => 'Giao hàng', 'completed' => 'Hoàn thành', 'cancelled' => 'Hủy đơn'][$to] ?>
                </button>
            </form>
        <?php endforeach ?>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100 p-3">
            <h6 class="fw-bold">Người nhận</h6>
            <div><?= esc($order['customerName']) ?></div>
            <div><?= esc($order['customerPhone']) ?></div>
            <div><?= esc($order['customerAddress']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100 p-3">
            <h6 class="fw-bold">Thông tin đơn</h6>
            <div>Ngày đặt: <?= $order['createdAt'] ? date('d/m/Y H:i', strtotime($order['createdAt'])) : '' ?></div>
            <div>Thanh toán: <?= $payment ? esc($config->paymentMethods[$payment['paymentMethod']] ?? $payment['paymentMethod']) : '—' ?></div>
            <div>Ghi chú: <?= nl2br(esc($order['note'] ?: '—')) ?></div>
        </div>
    </div>
</div>

<div class="card shadow-sm table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Sản phẩm</th><th>SKU</th><th class="text-end">Đơn giá</th><th class="text-end">SL</th><th class="text-end">Thành tiền</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
            <tr>
                <td><?= esc($i['productName']) ?><div class="small text-muted"><?= esc($i['color']) ?> / <?= esc($i['size']) ?></div></td>
                <td><code><?= esc($i['sku']) ?></code></td>
                <td class="text-end"><?= $money($i['price']) ?></td>
                <td class="text-end"><?= (int) $i['quantity'] ?></td>
                <td class="text-end"><?= $money($i['subtotal']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr><td colspan="4" class="text-end">Tạm tính</td><td class="text-end"><?= $money($order['totalAmount']) ?></td></tr>
            <tr><td colspan="4" class="text-end">Giảm giá</td><td class="text-end">-<?= $money($order['discountAmount']) ?></td></tr>
            <tr><th colspan="4" class="text-end">Khách phải trả</th><th class="text-end fs-5"><?= $money($order['finalAmount']) ?></th></tr>
        </tfoot>
    </table>
</div>
<?= $this->endSection() ?>
