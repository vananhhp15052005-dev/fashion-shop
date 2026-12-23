<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php use App\Libraries\ProductImageStorage; ?>
<?php $money = static fn ($n) => number_format((float) $n, 0, ',', '.') . '₫'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Tổng quan
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Sản phẩm</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="fw-bold fs-4 h3">Sản phẩm</h1>
    <a class="btn btn-primary" href="<?= site_url('admin/products/new') ?>">Thêm sản phẩm</a>
</div>

<div class="row g-3 mb-3">
    <?php foreach (['Tổng sản phẩm' => $stats['total'], 'Đang bán' => $stats['active'], 'Biến thể' => $stats['variants']] as $label => $value): ?>
        <div class="col-4"><div class="card p-3"><div class="text-muted small"><?= $label ?></div><div class="h4 mb-0"><?= $value ?></div></div></div>
    <?php endforeach ?>
</div>

<form class="card p-3 mb-3" method="get" action="<?= site_url('admin/products') ?>">
    <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="q" placeholder="Tên sản phẩm hoặc SKU" value="<?= esc($filters['q'], 'attr') ?>"></div>
        <div class="col-md-3">
            <select class="form-select" name="category">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $filters['category'] === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="status">
                <option value="">Mọi trạng thái</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Đang bán</option>
                <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Ngừng bán</option>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="stock">
                <option value="">Mọi tồn kho</option>
                <option value="low" <?= $filters['stock'] === 'low' ? 'selected' : '' ?>>Sắp hết (≤ <?= $lowStock ?>)</option>
                <option value="out" <?= $filters['stock'] === 'out' ? 'selected' : '' ?>>Hết hàng</option>
            </select>
        </div>
        <div class="col-md-1"><button class="btn btn-outline-dark w-100">Lọc</button></div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá bán</th>
                <th>Biến thể</th>
                <th>Tồn kho</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><div class="d-flex gap-3 align-items-center">
                    <img class="rounded border flex-shrink-0" width="48" height="64" style="width:48px;height:64px;object-fit:cover"
                         src="<?= esc(ProductImageStorage::src($p['image']), 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>">
                    <span class="fw-semibold"><?= esc($p['name']) ?></span>
                </div></td>
                <td><?= esc($p['categoryName']) ?></td>
                <td class="text-nowrap">
                    <?php if ($p['minPrice'] === null): ?>—
                    <?php else: ?><?= $money($p['minPrice']) ?><?= $p['maxPrice'] != $p['minPrice'] ? ' – ' . $money($p['maxPrice']) : '' ?><?php endif ?>
                </td>
                <td><?= $p['variantCount'] ?></td>
                <td>
                    <?php $stock = (int) $p['stock']; ?>
                    <span class="badge text-bg-<?= $stock === 0 ? 'danger' : ($stock <= $lowStock ? 'warning' : 'light') ?>"><?= $stock ?></span>
                </td>
                <td><span class="badge text-bg-<?= $p['status'] === 'active' ? 'success' : 'secondary' ?>"><?= $p['status'] === 'active' ? 'Đang bán' : 'Ngừng bán' ?></span></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-dark" href="<?= site_url("admin/products/{$p['id']}/edit") ?>">Sửa</a>
                    <form class="d-inline" method="post" action="<?= site_url("admin/products/{$p['id']}/status") ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-secondary"><?= $p['status'] === 'active' ? 'Ẩn' : 'Hiện' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        <?php if (! $products): ?><tr><td colspan="7" class="text-center text-muted py-5">Không có sản phẩm nào.</td></tr><?php endif ?>
        </tbody>
    </table>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end">
        <?= $pager->only(['q', 'category', 'status', 'stock'])->links('default', 'bootstrap_full') ?>
    </div>
</div>
<?= $this->endSection() ?>