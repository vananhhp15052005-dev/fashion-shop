<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Đăng ký<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title text-center mb-4">Tạo tài khoản</h4>

                <form action="<?= site_url('register') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="fullName" class="form-label">Họ và tên</label>
                        <input type="text" name="fullName" id="fullName"
                            class="form-control <?= isset($errors['fullName']) ? 'is-invalid' : '' ?>"
                            value="<?= esc(old('fullName')) ?>">
                        <div class="invalid-feedback"><?= esc($errors['fullName'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" name="username" id="username"
                               class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                               value="<?= esc(old('username')) ?>">
                        <div class="invalid-feedback"><?= esc($errors['username'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="tel" name="phone" id="phone"
                               class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                               value="<?= esc(old('phone')) ?>">
                        <div class="invalid-feedback"><?= esc($errors['phone'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" name="password" id="password"
                               class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                        <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Nhập lại mật khẩu</label>
                        <input type="password" name="confirmPassword" id="confirmPassword"
                               class="form-control <?= isset($errors['confirmPassword']) ? 'is-invalid' : '' ?>">
                        <div class="invalid-feedback"><?= esc($errors['confirmPassword'] ?? '') ?></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Đã có tài khoản? <a href="<?= site_url('login') ?>">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>