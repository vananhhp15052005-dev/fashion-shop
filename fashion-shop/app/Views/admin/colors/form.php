<?= $this->extend('layouts/admin') ?>

<?php
$isEdit = $color !== null;
$errors = session('errors') ?? [];
$action = $isEdit
    ? site_url('admin/colors/update/' . $color['id'])
    : site_url('admin/colors/store');
$title  = $isEdit ? 'Sửa màu sắc' : 'Thêm màu sắc';
$code   = old('colorCode', $color['colorCode'] ?? '#000000');
?>

<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Tổng quan
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin/colors') ?>" class="text-decoration-none">Màu sắc</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($title) ?></li>
    </ol>
</nav>

<div class="vstack gap-3">
    <h4 class="mb-1 fw-bold"><?= esc($title) ?></h4>
    <div class="">
        <div class="">
            <div class="card">
                <div class="card-body p-4">
                    <form action="<?= $action ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Tên màu <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" placeholder="Ví dụ: Đỏ đô, Xanh navy, Trắng kem..."
                                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                value="<?= old('name', esc($color['name'] ?? '')) ?>">
                            <div class="invalid-feedback"><?= esc($errors['name'] ?? '') ?></div>
                        </div>

                        <div class="mb-4">
                            <label for="colorCode" class="form-label">Mã màu <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <input type="color" id="colorPicker" class="form-control form-control-color"
                                    value="<?= esc($code, 'attr') ?>" title="Chọn màu" style="max-width:60px">
                                <input type="text" name="colorCode" id="colorCode" maxlength="7" placeholder="#RRGGBB"
                                    class="form-control text-uppercase <?= isset($errors['colorCode']) ? 'is-invalid' : '' ?>"
                                    value="<?= esc($code, 'attr') ?>">
                                <div class="invalid-feedback"><?= esc($errors['colorCode'] ?? '') ?></div>
                            </div>
                            <div class="form-text">Bấm ô vuông để chọn màu, hoặc nhập mã hex (ví dụ #FF0000).</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Thêm mới' ?>
                            </button>
                            <a href="<?= site_url('admin/colors') ?>" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const picker = document.getElementById('colorPicker');
    const input  = document.getElementById('colorCode');

    picker.addEventListener('input', () => {
        input.value = picker.value.toUpperCase();
        input.classList.remove('is-invalid');
    });

    // Gõ mã hex hợp lệ -> cập nhật ô chọn màu
    input.addEventListener('input', () => {
        let v = input.value.trim();
        if (v && v[0] !== '#') v = '#' + v;
        if (/^#[0-9a-fA-F]{6}$/.test(v)) picker.value = v;
    });
</script>
<?= $this->endSection() ?>