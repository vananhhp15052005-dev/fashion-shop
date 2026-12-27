<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?><?= $voucher ? 'Sửa voucher' : 'Thêm voucher' ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
    // DATETIME trong database -> định dạng của input datetime-local
    $toInput = static fn (?string $value) => $value ? date('Y-m-d\TH:i', strtotime($value)) : '';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item"><a href="<?= site_url('admin/vouchers') ?>" class="text-decoration-none">Voucher</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $voucher ? esc($voucher['code']) : 'Thêm mới' ?></li>
    </ol>
</nav>

<h4 class="mb-3 fw-bold"><?= $voucher ? 'Sửa voucher' : 'Thêm voucher' ?></h4>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach ?>
    </div>
<?php endif ?>

<form class="card shadow-sm p-4" method="post"
    action="<?= site_url($voucher ? 'admin/vouchers/update/' . $voucher['id'] : 'admin/vouchers/store') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Mã voucher</label>
            <input class="form-control text-uppercase" name="code" maxlength="20" pattern="[A-Za-z0-9_\-]+" required placeholder="VD: SALE50K"
                value="<?= esc(old('code', $voucher['code'] ?? '', false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Trạng thái</label>
            <select class="form-select" name="status">
                <option value="active">Đang bật</option>
                <option value="inactive" <?= old('status', $voucher['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm tắt</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Số tiền giảm (₫)</label>
            <input type="number" class="form-control" name="discountValue" min="1" step="any" required
                value="<?= esc(old('discountValue', isset($voucher) ? (float) $voucher['discountValue'] : '', false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Giá trị đơn tối thiểu (₫)</label>
            <input type="number" class="form-control" name="minOrderAmount" min="0" step="any" required
                value="<?= esc(old('minOrderAmount', isset($voucher) ? (float) $voucher['minOrderAmount'] : 0, false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Bắt đầu</label>
            <input type="datetime-local" class="form-control" name="startDate" required
                value="<?= esc(old('startDate', $toInput($voucher['startDate'] ?? null), false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Kết thúc</label>
            <input type="datetime-local" class="form-control" name="endDate" required
                value="<?= esc(old('endDate', $toInput($voucher['endDate'] ?? null), false), 'attr') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="description" rows="3"><?= esc(old('description', $voucher['description'] ?? '', false)) ?></textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Lưu</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/vouchers') ?>">Hủy</a>
    </div>
</form>
<?= $this->endSection() ?>
