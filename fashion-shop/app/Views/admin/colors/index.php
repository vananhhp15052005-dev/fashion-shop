<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Màu sắc<?= $this->endSection() ?>

<?= $this->section('content') ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Tổng quan
            </a>
        </li>
        <?php if ($keyword !== ''): ?>
            <li class="breadcrumb-item">
                <a href="<?= site_url('admin/colors') ?>" class="text-decoration-none">Màu sắc</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Tìm kiếm: “<?= esc($keyword) ?>”</li>
        <?php else: ?>
            <li class="breadcrumb-item active" aria-current="page">Màu sắc</li>
        <?php endif ?>
    </ol>
</nav>

<div class='vstack gap-3'>
    <h4 class="mb-1 fw-bold">Quản lý màu sắc</h4>
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <form method="get" action="<?= site_url('admin/colors') ?>" class="d-flex gap-2">
                <input type="search" name="q" class="form-control" placeholder="Tìm theo tên hoặc mã màu..."
                    value="<?= esc($keyword) ?>">
                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= site_url('admin/colors/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm màu
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px">ID</th>
                        <th style="width:90px">Màu</th>
                        <th>Tên màu</th>
                        <th style="width:140px">Mã màu</th>
                        <th class="text-center" style="width:130px">Biến thể</th>
                        <th class="text-end" style="width:130px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($colors)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Chưa có màu nào</td></tr>
                <?php endif ?>

                <?php foreach ($colors as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <?php
                            $hex = preg_match('/^#[0-9A-Fa-f]{6}$/', $c['colorCode']) ? $c['colorCode'] : '#FFFFFF';
                        ?>
                        <td>
                            <span class="d-inline-block rounded border"
                                style="width:32px;height:32px;background-color:<?= $hex ?>"
                                title="<?= esc($c['colorCode']) ?>">
                            </span>
                        </td>
                        <td class="fw-semibold"><?= esc($c['name']) ?></td>
                        <td><code><?= esc($c['colorCode']) ?></code></td>
                        <td class="text-center"><?= (int) $c['variantCount'] ?></td>
                        <td class="text-end">
                            <a href="<?= site_url('admin/colors/edit/' . $c['id']) ?>"
                            class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>

                            <form action="<?= site_url('admin/colors/delete/' . $c['id']) ?>" method="post"
                                class="d-inline"
                                onsubmit="return confirm('Xóa màu &quot;<?= esc($c['name'], 'js') ?>&quot;?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->only(['q'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>