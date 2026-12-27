<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php use App\Libraries\ProductImageStorage; ?>
<?php $action = $product ? site_url("admin/products/{$product['id']}") : site_url('admin/products'); ?>

<style>
    .pf-cover { width: 100%; aspect-ratio: 3 / 4; max-height: 320px; object-fit: contain;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color); border-radius: .5rem; }
    .pf-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: .75rem; }
    .pf-item { border: 1px solid var(--bs-border-color); border-radius: .5rem; padding: .375rem; max-width: 180px; }
    .pf-item img { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; border-radius: .25rem; }
    .pf-item.is-primary { border: 2px solid var(--bs-primary); }
    .pf-swatch { display: inline-block; width: 14px; height: 14px; border-radius: 50%;
        border: 1px solid var(--bs-border-color); vertical-align: -2px; }
    .pf-table { min-width: 820px; }
</style>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item"><a href="<?= site_url('admin/products') ?>">Sản phẩm</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $product ? esc($product['name']) : 'Thêm sản phẩm' ?></li>
    </ol>
</nav>

<h1 class="fw-bold fs-4 mb-3"><?= $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>

<form class="card mb-4" method="post" action="<?= $action ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body p-3 p-md-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <label class="form-label" for="name">Tên sản phẩm</label>
                <input class="form-control mb-3" id="name" name="name" maxlength="255" required value="<?= esc(old('name', $product['name'] ?? '', false), 'attr') ?>">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="categoryId">Danh mục</label>
                        <select class="form-select" id="categoryId" name="categoryId" required>
                            <option value="">-- Chọn --</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= old('categoryId', $product['categoryId'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="status">Trạng thái</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active">Đang bán</option>
                            <option value="inactive" <?= old('status', $product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Ngừng bán</option>
                        </select>
                    </div>
                </div>
                <label class="form-label" for="description">Mô tả (chất liệu, form dáng, bảo quản)</label>
                <textarea class="form-control" id="description" name="description" rows="8" required><?= esc(old('description', $product['description'] ?? '', false)) ?></textarea>
            </div>
            <div class="col-lg-4">
                <label class="form-label" for="image">Ảnh đại diện (≤ 2MB)</label>
                <img id="coverPreview" class="pf-cover mb-2 <?= $product ? '' : 'd-none' ?>" alt="Ảnh đại diện"
                     <?php if ($product): ?>src="<?= esc(ProductImageStorage::src($product['image']), 'attr') ?>"<?php endif ?>>
                <input class="form-control" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/avif" <?= $product ? '' : 'required' ?>>
            </div>
        </div>
    </div>
    <div class="card-footer text-end"><button class="btn btn-primary">Lưu sản phẩm</button></div>
</form>

<?php if ($product): ?>
<form class="card p-3 p-md-4 mb-4" method="post" action="<?= site_url("admin/products/{$product['id']}/variants/generate") ?>">
    <?= csrf_field() ?>
    <h2 class="h5 mb-3">Thêm biến thể (màu × size)</h2>
    <div class="form-label fw-semibold">Màu sắc</div>
    <div class="mb-3 d-flex flex-wrap gap-2">
        <?php foreach ($colors as $c): ?>
            <input class="btn-check" type="checkbox" id="color<?= $c['id'] ?>" name="colors[]" value="<?= $c['id'] ?>">
            <label class="btn btn-sm btn-outline-secondary" for="color<?= $c['id'] ?>">
                <span class="pf-swatch me-1" style="background: <?= esc($c['colorCode'], 'attr') ?>"></span><?= esc($c['name']) ?>
            </label>
        <?php endforeach ?>
    </div>
    <div class="form-label fw-semibold">Kích cỡ (size)</div>
    <div class="mb-3 d-flex flex-wrap gap-2">
        <?php foreach ($sizes as $s): ?>
            <input class="btn-check" type="checkbox" id="size<?= $s['id'] ?>" name="sizes[]" value="<?= $s['id'] ?>">
            <label class="btn btn-sm btn-outline-secondary" for="size<?= $s['id'] ?>"><?= esc($s['name']) ?></label>
        <?php endforeach ?>
    </div>
    <div class="row g-3 align-items-end">
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="genPrice">Giá niêm yết (₫)</label>
            <input class="form-control" id="genPrice" type="number" min="0" name="price" placeholder="VD: 350000" required>
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="genSalePrice">Giá bán (₫)</label>
            <input class="form-control" id="genSalePrice" type="number" min="0" name="salePrice" placeholder="Trống = giá niêm yết">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="genStock">Tồn kho ban đầu</label>
            <input class="form-control" id="genStock" type="number" min="0" name="stock" value="0" required>
        </div>
        <div class="col-sm-6 col-lg-3"><button class="btn btn-primary w-100">Tạo biến thể</button></div>
    </div>
</form>

<?php if ($variants): ?>
<form class="card p-3 p-md-4 mb-4" method="post" action="<?= site_url("admin/products/{$product['id']}/variants") ?>">
    <?= csrf_field() ?>
    <h2 class="h5">Giá và tồn kho</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle pf-table">
            <thead class="table-light"><tr><th>Màu</th><th>Size</th><th>SKU</th><th>Giá niêm yết</th><th>Giá bán</th><th>Tồn</th><th>Trạng thái</th></tr></thead>
            <tbody>
            <?php foreach ($variants as $v): $n = "variants[{$v['id']}]"; ?>
                <tr>
                    <td class="text-nowrap"><span class="pf-swatch me-1" style="background: <?= esc($v['colorCode'], 'attr') ?>"></span><?= esc($v['colorName']) ?></td>
                    <td><?= esc($v['sizeName']) ?></td>
                    <td><input class="form-control form-control-sm" name="<?= $n ?>[sku]" maxlength="50" required value="<?= esc($v['sku'], 'attr') ?>"></td>
                    <td><input class="form-control form-control-sm" type="number" min="0" step="any" name="<?= $n ?>[price]" required value="<?= (float) $v['price'] ?>"></td>
                    <td><input class="form-control form-control-sm" type="number" min="0" step="any" name="<?= $n ?>[salePrice]" required value="<?= (float) $v['salePrice'] ?>"></td>
                    <td>
                        <input type="hidden" name="<?= $n ?>[oldStock]" value="<?= (int) $v['stock'] ?>">
                        <input class="form-control form-control-sm" type="number" min="0" name="<?= $n ?>[stock]" required value="<?= (int) $v['stock'] ?>">
                    </td>
                    <td><select class="form-select form-select-sm" name="<?= $n ?>[status]">
                        <option value="active">Bán</option>
                        <option value="inactive" <?= $v['status'] === 'inactive' ? 'selected' : '' ?>>Ẩn</option>
                    </select></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="text-end"><button class="btn btn-primary">Lưu bảng biến thể</button></div>
</form>

<div class="card p-3 p-md-4 mb-4">
    <h2 class="h5">Ảnh theo biến thể</h2>
    <form class="row g-2 mb-3 align-items-center" method="post" enctype="multipart/form-data" action="<?= site_url("admin/products/{$product['id']}/images") ?>">
        <?= csrf_field() ?>
        <div class="col-md-4"><select class="form-select" name="variantId">
            <?php foreach ($variants as $v): ?><option value="<?= $v['id'] ?>"><?= esc("{$v['colorName']} / {$v['sizeName']}") ?></option><?php endforeach ?>
        </select></div>
        <div class="col-md-4"><input class="form-control" type="file" name="images[]" multiple required accept="image/jpeg,image/png,image/webp"></div>
        <div class="col-6 col-md-2"><label><input class="form-check-input me-1" type="checkbox" name="sameColor" value="1" checked>Cả màu này</label></div>
        <div class="col-6 col-md-2"><button class="btn btn-primary w-100">Tải lên</button></div>
    </form>

    <?php foreach ($variants as $v): if (! $images[$v['id']]) { continue; } ?>
        <h3 class="h6 mt-3"><?= esc("{$v['colorName']} / {$v['sizeName']}") ?></h3>
        <div class="pf-gallery">
            <?php foreach ($images[$v['id']] as $img): $base = "admin/products/{$product['id']}/images/{$img['id']}"; ?>
                <div class="pf-item text-center <?= $img['isPrimary'] ? 'is-primary' : '' ?>">
                    <a href="<?= esc(ProductImageStorage::src($img['url']), 'attr') ?>" target="_blank" rel="noopener">
                        <img src="<?= esc(ProductImageStorage::src($img['url']), 'attr') ?>" alt="Ảnh sản phẩm" loading="lazy">
                    </a>
                    <div class="mt-2 d-flex gap-1 justify-content-center">
                        <form method="post" action="<?= site_url("{$base}/primary") ?>"><?= csrf_field() ?>
                            <button class="btn btn-sm <?= $img['isPrimary'] ? 'btn-primary' : 'btn-outline-secondary' ?>" title="Đặt làm ảnh chính">★</button></form>
                        <form method="post" action="<?= site_url("{$base}/delete") ?>" onsubmit="return confirm('Xóa ảnh này?')"><?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" title="Xóa ảnh">×</button></form>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    <?php endforeach ?>
</div>
<?php endif ?>
<?php endif ?>

<script>
document.getElementById('image').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const img = document.getElementById('coverPreview');
    img.src = URL.createObjectURL(file);
    img.classList.remove('d-none');
});
</script>
<?= $this->endSection() ?>