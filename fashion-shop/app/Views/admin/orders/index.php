<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Đơn hàng<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $money = static fn ($n) => number_format((float) $n, 0, ',', '.') . '₫'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Đơn hàng</li>
    </ol>
</nav>

<div class="vstack gap-3">
    <h4 class="mb-1 fw-bold">Quản lý đơn hàng</h4>

    <ul class="nav nav-pills gap-1">
        <li class="nav-item">
            <a class="nav-link <?= $status === '' ? 'active' : '' ?>" href="<?= site_url('admin/orders') ?>">Tất cả (<?= array_sum($counts) ?>)</a>
        </li>
        <?php foreach ($config->statuses as $key => [$text]): ?>
            <li class="nav-item">
                <a class="nav-link <?= $status === $key ? 'active' : '' ?>" href="<?= site_url('admin/orders') . '?status=' . $key ?>">
                    <?= $text ?> (<?= (int) ($counts[$key] ?? 0) ?>)
                </a>
            </li>
        <?php endforeach ?>
    </ul>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <form method="get" action="<?= site_url('admin/orders') ?>" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" name="q" class="form-control w-auto" placeholder="Mã đơn, tên, SĐT..." value="<?= esc($keyword) ?>">
                <input type="date" name="from" class="form-control w-auto" title="Từ ngày" value="<?= esc($from, 'attr') ?>">
                <input type="date" name="to" class="form-control w-auto" title="Đến ngày" value="<?= esc($to, 'attr') ?>">
                <input type="hidden" name="status" value="<?= esc($status, 'attr') ?>">
                <button class="btn btn-outline-secondary" type="submit" title="Tìm"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th class="text-end">Thanh toán</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có đơn hàng nào</td></tr>
                <?php endif ?>
                <?php foreach ($orders as $o): [$text, $color] = $config->statuses[$o['status']] ?? $config->statuses['pending']; ?>
                    <tr>
                        <td class="fw-semibold">#<?= $o['id'] ?></td>
                        <td>
                            <div><?= esc($o['customerName']) ?></div>
                            <div class="small text-muted"><?= esc($o['customerPhone']) ?></div>
                        </td>
                        <td><?= $o['createdAt'] ? date('d/m/Y H:i', strtotime($o['createdAt'])) : '' ?></td>
                        <td class="text-end"><?= $money($o['finalAmount']) ?></td>
                        <td><span class="badge text-bg-<?= $color ?>"><?= $text ?></span></td>
                        <td class="text-end">
                            <a href="<?= site_url('admin/orders/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->only(['q', 'status', 'from', 'to'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
