<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Danh mục<?= $this->endSection() ?>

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
                <a href="<?= site_url('admin/categories') ?>" class="text-decoration-none">Danh mục</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Tìm kiếm: “<?= esc($keyword) ?>”</li>
        <?php else: ?>
            <li class="breadcrumb-item active" aria-current="page">Danh mục</li>
        <?php endif ?>
    </ol>
</nav>

<div class="vstack gap-3">
    <h1 class='fs-4 fw-bold'>Quản lý danh mục</h1>

    <div class="card">
        <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-end align-items-center py-3">
            <form method="get" action="<?= site_url('admin/categories') ?>" class="d-flex gap-2">
                <input type="search" name="q" class="form-control" placeholder="Tìm theo tên..."
                    value="<?= esc($keyword) ?>">
                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm danh mục
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px">ID</th>
                        <th>Tên danh mục</th>
                        <th>Danh mục cha</th>
                        <th>Mô tả</th>
                        <th class="text-center">Sản phẩm</th>
                        <th>Ngày tạo</th>
                        <th class="text-end" style="width:130px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có danh mục nào</td></tr>
                <?php endif ?>

                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td class="fw-semibold"><?= esc($c['name']) ?></td>
                        <td>
                            <?php if ($c['parentName']): ?>
                                <span class="badge text-bg-secondary"><?= esc($c['parentName']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">&mdash;</span>
                            <?php endif ?>
                        </td>
                        <td class="text-muted"><?= esc(mb_strimwidth($c['description'] ?? '', 0, 60, '…')) ?></td>
                        <td class="text-center"><?= (int) $c['productCount'] ?></td>
                        <td><?= $c['createdAt'] ? date('d/m/Y', strtotime($c['createdAt'])) : '' ?></td>
                        <td class="text-end">
                            <a href="<?= site_url('admin/categories/edit/' . $c['id']) ?>"
                            class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>

                            <form action="<?= site_url('admin/categories/delete/' . $c['id']) ?>" method="post"
                                class="d-inline"
                                onsubmit="return confirm('Xóa danh mục &quot;<?= esc($c['name'], 'js') ?>&quot;?')">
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