<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Voucher<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $money = static fn ($n) => number_format((float) $n, 0, ',', '.') . '₫'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Voucher</li>
    </ol>
</nav>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach ?>
    </div>
<?php endif ?>

<div class="vstack gap-3">
    <h4 class="mb-1 fw-bold">Quản lý voucher</h4>
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <form method="get" action="<?= site_url('admin/vouchers') ?>" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" class="form-control w-auto" placeholder="Mã hoặc mô tả..." value="<?= esc($keyword) ?>">
                <select name="state" class="form-select w-auto">
                    <option value="">Mọi trạng thái</option>
                    <?php foreach (['running' => 'Đang áp dụng', 'upcoming' => 'Sắp diễn ra', 'expired' => 'Hết hạn', 'inactive' => 'Tạm tắt'] as $key => $text): ?>
                        <option value="<?= $key ?>" <?= $state === $key ? 'selected' : '' ?>><?= $text ?></option>
                    <?php endforeach ?>
                </select>
                <button class="btn btn-outline-secondary" type="submit" title="Tìm"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= site_url('admin/vouchers/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Thêm voucher</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Mã</th><th class="text-end">Giảm</th><th class="text-end">Đơn tối thiểu</th><th>Thời gian</th><th class="text-center">Đã dùng</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
                </thead>
                <tbody>
                <?php if (empty($vouchers)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có voucher nào</td></tr>
                <?php endif ?>
                <?php foreach ($vouchers as $v): ?>
                    <?php
                        if ($v['status'] !== 'active') {
                            [$text, $color] = ['Tạm tắt', 'secondary'];
                        } elseif ($v['startDate'] > $now) {
                            [$text, $color] = ['Sắp diễn ra', 'info'];
                        } elseif ($v['endDate'] < $now) {
                            [$text, $color] = ['Hết hạn', 'danger'];
                        } else {
                            [$text, $color] = ['Đang áp dụng', 'success'];
                        }
                    ?>
                    <tr>
                        <td><code class="fs-6 fw-bold"><?= esc($v['code']) ?></code><div class="small text-muted"><?= esc($v['description']) ?></div></td>
                        <td class="text-end fw-semibold"><?= $money($v['discountValue']) ?></td>
                        <td class="text-end"><?= $money($v['minOrderAmount']) ?></td>
                        <td class="text-nowrap small">
                            <?= date('d/m/Y H:i', strtotime($v['startDate'])) ?><br>
                            đến <?= date('d/m/Y H:i', strtotime($v['endDate'])) ?>
                        </td>
                        <td class="text-center"><?= (int) $v['usedCount'] ?></td>
                        <td><span class="badge text-bg-<?= $color ?>"><?= $text ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url('admin/vouchers/edit/' . $v['id']) ?>" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <form action="<?= site_url('admin/vouchers/delete/' . $v['id']) ?>" method="post" class="d-inline"
                                onsubmit="return confirm('Xóa voucher &quot;<?= esc($v['code'], 'js') ?>&quot;?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->only(['q', 'state'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
