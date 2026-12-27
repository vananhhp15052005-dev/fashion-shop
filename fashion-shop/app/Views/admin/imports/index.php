<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Nhập hàng<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $labels = ['pending' => ['Chờ nhập', 'warning'], 'processing' => ['Đang xử lý', 'info'], 'completed' => ['Hoàn thành', 'success']]; ?>
<?php $money = static fn ($n) => number_format((float) $n, 0, ',', '.') . '₫'; ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Nhập hàng</li>
    </ol>
</nav>

<div class="vstack gap-3">
    <h4 class="mb-1 fw-bold">Quản lý nhập hàng</h4>
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <form method="get" action="<?= site_url('admin/imports') ?>" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" class="form-control w-auto" placeholder="Mã phiếu..." value="<?= esc($keyword) ?>">
                <select name="supplier" class="form-select w-auto">
                    <option value="">Mọi nhà cung cấp</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $supplier === (int) $s['id'] ? 'selected' : '' ?>><?= esc($s['name']) ?></option>
                    <?php endforeach ?>
                </select>
                <select name="status" class="form-select w-auto">
                    <option value="">Mọi trạng thái</option>
                    <?php foreach ($labels as $key => [$text]): ?>
                        <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= $text ?></option>
                    <?php endforeach ?>
                </select>
                <button class="btn btn-outline-secondary" type="submit" title="Tìm"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= site_url('admin/imports/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tạo phiếu nhập</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Nhà cung cấp</th>
                        <th>Ngày tạo</th>
                        <th class="text-end">Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($receipts)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Chưa có phiếu nhập nào</td></tr>
                <?php endif ?>
                <?php foreach ($receipts as $r): [$text, $color] = $labels[$r['status']] ?? $labels['pending']; ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($r['code']) ?></td>
                        <td><?= esc($r['supplierName']) ?></td>
                        <td><?= $r['createdAt'] ? date('d/m/Y', strtotime($r['createdAt'])) : '' ?></td>
                        <td class="text-end"><?= $money($r['totalAmount']) ?></td>
                        <td><span class="badge text-bg-<?= $color ?>"><?= $text ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url('admin/imports/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Xem"><i class="bi bi-eye"></i></a>
                            <?php if ($r['status'] !== 'completed'): ?>
                                <a href="<?= site_url('admin/imports/edit/' . $r['id']) ?>" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <?php endif ?>
                            <?php if ($r['status'] === 'pending'): ?>
                                <form action="<?= site_url('admin/imports/delete/' . $r['id']) ?>" method="post" class="d-inline"
                                    onsubmit="return confirm('Xóa phiếu nhập này?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->only(['q', 'status', 'supplier'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
