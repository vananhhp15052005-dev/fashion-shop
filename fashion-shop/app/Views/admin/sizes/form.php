<?= $this->extend('layouts/admin') ?>

<?php
$isEdit = $size !== null;
$errors = session('errors') ?? [];
$action = $isEdit
    ? site_url('admin/sizes/update/' . $size['id'])
    : site_url('admin/sizes/store');
$title  = $isEdit ? 'Sửa size' : 'Thêm size';
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Tổng quan
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin/sizes') ?>" class="text-decoration-none">Size</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($title) ?></li>
    </ol>
</nav>


<div class="vstack gap-3">
    <h1 class='fs-4 fw-bold'><?= esc($title) ?></h1>
    <div class="">
        <div class="card">
            <div class="card-body p-4">
                <form action="<?= $action ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên size <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" placeholder="Ví dụ: M, L, XL, 40, 41..."
                               class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                               value="<?= old('name', esc($size['name'] ?? '')) ?>">
                        <div class="invalid-feedback"><?= esc($errors['name'] ?? '') ?></div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Mô tả <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="4"
                                  placeholder="Ví dụ: Cao 1m60 - 1m68, nặng 55 - 62kg"
                                  class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= old('description', esc($size['description'] ?? '')) ?></textarea>
                        <div class="invalid-feedback"><?= esc($errors['description'] ?? '') ?></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Thêm mới' ?>
                        </button>
                        <a href="<?= site_url('admin/sizes') ?>" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>