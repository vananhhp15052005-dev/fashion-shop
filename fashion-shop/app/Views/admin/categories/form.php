<?= $this->extend('layouts/admin') ?>

<?php
$isEdit = $category !== null;
$errors = session('errors') ?? [];
$action = $isEdit
    ? site_url('admin/categories/update/' . $category['id'])
    : site_url('admin/categories/store');
$title  = $isEdit ? 'Sửa danh mục' : 'Thêm danh mục';
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Tổng quan
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin/categories') ?>" class="text-decoration-none">Danh mục</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($title) ?></li>
    </ol>
</nav>

<div class="vstack gap-3">
    <h1 class='fs-4 fw-bold'><?= esc($title) ?></h1>
    <div class="">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="<?= $action ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                               value="<?= old('name', esc($category['name'] ?? '')) ?>">
                        <div class="invalid-feedback"><?= esc($errors['name'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="parentId" class="form-label">Danh mục cha</label>
                        <?php $selected = (string) old('parentId', $category['parentId'] ?? ''); ?>
                        <select name="parentId" id="parentId"
                                class="form-select <?= isset($errors['parentId']) ? 'is-invalid' : '' ?>">
                            <option value="">-- Không có (danh mục gốc) --</option>
                            <?php foreach ($parents as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= $selected === (string) $p['id'] ? 'selected' : '' ?>>
                                    <?= esc($p['name']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback"><?= esc($errors['parentId'] ?? '') ?></div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea name="description" id="description" rows="4" class="form-control"><?= old('description', esc($category['description'] ?? '')) ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Thêm mới' ?>
                        </button>
                        <a href="<?= site_url('admin/categories') ?>" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>