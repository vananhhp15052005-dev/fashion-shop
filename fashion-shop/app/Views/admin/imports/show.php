<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Chi tiết phiếu nhập<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $labels = ['pending' => ['Chờ nhập', 'warning'], 'processing' => ['Đang xử lý', 'info'], 'completed' => ['Hoàn thành', 'success']]; ?>
<?php $money = static fn ($n) => number_format((float) $n, 0, ',', '.') . '₫'; ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item"><a href="<?= site_url('admin/imports') ?>" class="text-decoration-none">Nhập hàng</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($receipt['code']) ?></li>
    </ol>
</nav>
<?php [$text, $color] = $labels[$receipt['status']] ?? $labels['pending']; ?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Phiếu <?= esc($receipt['code']) ?> <span class="badge text-bg-<?= $color ?> fs-6"><?= $text ?></span></h4>
    <div class="d-flex gap-2">
        <?php if ($receipt['status'] !== 'completed'): ?>
            <a href="<?= site_url('admin/imports/edit/' . $receipt['id']) ?>" class="btn btn-outline-primary">Sửa</a>
        <?php endif ?>
        <?php foreach ($next[$receipt['status']] ?? [] as $to): ?>
            <form method="post" action="<?= site_url('admin/imports/status/' . $receipt['id']) ?>"
                <?= $to === 'completed' ? 'onsubmit="return confirm(\'Hoàn thành phiếu sẽ cộng tồn kho và không thể sửa lại. Tiếp tục?\')"' : '' ?>>
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="<?= $to ?>">
                <button class="btn btn-<?= $to === 'completed' ? 'success' : 'info' ?>">
                    <?= $to === 'completed' ? 'Hoàn thành nhập kho' : 'Bắt đầu xử lý' ?>
                </button>
            </form>
        <?php endforeach ?>
    </div>
</div>

<div class="card shadow-sm p-3 mb-3">
    <div><strong>Nhà cung cấp:</strong> <?= esc($receipt['supplierName']) ?></div>
    <div><strong>Ngày tạo:</strong> <?= $receipt['createdAt'] ? date('d/m/Y H:i', strtotime($receipt['createdAt'])) : '' ?></div>
    <div><strong>Ghi chú:</strong> <?= nl2br(esc($receipt['note'] ?: '—')) ?></div>
</div>

<div class="card shadow-sm table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Sản phẩm</th><th>SKU</th><th class="text-end">Số lượng</th><th class="text-end">Đơn giá</th><th class="text-end">Thành tiền</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
            <tr>
                <td><?= esc($i['productName']) ?> <span class="text-muted">(<?= esc($i['colorName']) ?> / <?= esc($i['sizeName']) ?>)</span></td>
                <td><code><?= esc($i['sku']) ?></code></td>
                <td class="text-end"><?= (int) $i['quantity'] ?></td>
                <td class="text-end"><?= $money($i['unitPrice']) ?></td>
                <td class="text-end"><?= $money($i['subtotal']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot><tr><th colspan="4" class="text-end">Tổng cộng</th><th class="text-end"><?= $money($receipt['totalAmount']) ?></th></tr></tfoot>
    </table>
</div>
<?= $this->endSection() ?>
