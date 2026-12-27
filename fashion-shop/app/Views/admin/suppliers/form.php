<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?><?= $supplier ? 'Sửa nhà cung cấp' : 'Thêm nhà cung cấp' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Tổng quan
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin/suppliers') ?>" class="text-decoration-none">Nhà cung cấp</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= $supplier ? esc($supplier['name']) : 'Thêm mới' ?></li>
    </ol>
</nav>

<h4 class="mb-3 fw-bold"><?= $supplier ? 'Sửa nhà cung cấp' : 'Thêm nhà cung cấp' ?></h4>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach ?>
    </div>
<?php endif ?>

<form class="card shadow-sm p-4" method="post"
    action="<?= site_url($supplier ? 'admin/suppliers/update/' . $supplier['id'] : 'admin/suppliers/store') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Tên nhà cung cấp</label>
            <input class="form-control" name="name" maxlength="100" required
                value="<?= esc(old('name', $supplier['name'] ?? '', false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Số điện thoại</label>
            <input type="tel" class="form-control" name="phone" maxlength="20" required
                value="<?= esc(old('phone', $supplier['phone'] ?? '', false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" maxlength="100" required
                value="<?= esc(old('email', $supplier['email'] ?? '', false), 'attr') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Trạng thái</label>
            <select class="form-select" name="status">
                <option value="active">Đang hợp tác</option>
                <option value="inactive" <?= old('status', $supplier['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Ngừng hợp tác</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Địa chỉ</label>
            <input class="form-control" name="address" maxlength="255" required
                value="<?= esc(old('address', $supplier['address'] ?? '', false), 'attr') ?>">
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Lưu</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/suppliers') ?>">Hủy</a>
    </div>
</form>
<?= $this->endSection() ?>
