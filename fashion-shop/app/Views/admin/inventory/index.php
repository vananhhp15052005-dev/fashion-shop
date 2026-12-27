<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?>Tồn kho<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php use App\Libraries\ProductImageStorage; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Tồn kho</li>
    </ol>
</nav>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach ?>
    </div>
<?php endif ?>

<div class="vstack gap-3">
    <h4 class="mb-1 fw-bold">Quản lý tồn kho</h4>

    <div class="row g-3">
        <?php foreach ([
            ['Biến thể', $stats['variants'], 'dark'],
            ['Tổng số lượng', $stats['units'], 'dark'],
            ['Sắp hết', $stats['lowStock'], 'warning'],
            ['Hết hàng', $stats['outStock'], 'danger'],
        ] as [$label, $value, $color]): ?>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm p-3">
                    <div class="text-muted small"><?= $label ?></div>
                    <div class="h4 mb-0 text-<?= $color ?>"><?= number_format((int) $value, 0, ',', '.') ?></div>
                </div>
            </div>
        <?php endforeach ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <form method="get" action="<?= site_url('admin/inventory') ?>" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" class="form-control w-auto" placeholder="Tên sản phẩm hoặc SKU..." value="<?= esc($keyword) ?>">
                <select name="category" class="form-select w-auto">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $category === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                    <?php endforeach ?>
                </select>
                <select name="stock" class="form-select w-auto">
                    <option value="">Mọi tồn kho</option>
                    <option value="low" <?= $stock === 'low' ? 'selected' : '' ?>>Sắp hết (≤ <?= $lowStock ?>)</option>
                    <option value="out" <?= $stock === 'out' ? 'selected' : '' ?>>Hết hàng</option>
                </select>
                <button class="btn btn-outline-secondary" type="submit" title="Tìm"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Sản phẩm</th><th>SKU</th><th>Màu / Size</th><th class="text-center">Tồn kho</th><th style="width:330px">Điều chỉnh</th></tr>
                </thead>
                <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Không có dữ liệu</td></tr>
                <?php endif ?>
                <?php foreach ($rows as $r): $quantity = (int) $r['quantity']; ?>
                    <tr>
                        <td>
                            <div class="d-flex gap-2 align-items-center">
                                <img class="rounded border flex-shrink-0" width="48" height="64" style="width:48px;height:64px;object-fit:cover"
                                    src="<?= esc(ProductImageStorage::src($r['image']), 'attr') ?>" alt="">
                                <div>
                                    <div class="fw-semibold"><?= esc($r['productName']) ?></div>
                                    <div class="small text-muted">
                                        <?= esc($r['categoryName']) ?><?= $r['status'] === 'active' ? '' : ' · Đang ẩn' ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td><code><?= esc($r['sku']) ?></code></td>
                        <td class="text-nowrap">
                            <span class="d-inline-block rounded-circle border align-middle me-1"
                                style="width:14px;height:14px;background-color:<?= esc($r['colorCode'], 'attr') ?>"></span>
                            <?= esc($r['colorName']) ?> / <?= esc($r['sizeName']) ?>
                        </td>
                        <td class="text-center">
                            <span class="badge fs-6 text-bg-<?= $quantity === 0 ? 'danger' : ($quantity <= $lowStock ? 'warning' : 'success') ?>"><?= $quantity ?></span>
                        </td>
                        <td>
                            <form method="post" action="<?= site_url('admin/inventory/adjust/' . $r['id']) ?>" class="input-group input-group-sm">
                                <?= csrf_field() ?>
                                <input type="hidden" name="oldQuantity" value="<?= $quantity ?>">
                                <select name="mode" class="form-select">
                                    <option value="increase">Cộng thêm</option>
                                    <option value="decrease">Trừ bớt</option>
                                    <option value="set">Kiểm kê (đặt lại)</option>
                                </select>
                                <input type="number" name="quantity" class="form-control" min="0" step="1" placeholder="SL" required>
                                <button class="btn btn-primary">Lưu</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->only(['q', 'category', 'stock'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
