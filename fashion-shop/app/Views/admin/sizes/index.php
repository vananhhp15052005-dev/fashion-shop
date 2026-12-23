<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Size<?= $this->endSection() ?>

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
                <a href="<?= site_url('admin/sizes') ?>" class="text-decoration-none">Size</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Tìm kiếm: “<?= esc($keyword) ?>”</li>
        <?php else: ?>
            <li class="breadcrumb-item active" aria-current="page">Size</li>
        <?php endif ?>
    </ol>
</nav>

<div class='vstack gap-3'>
    <h4 class="mb-1 fw-bold">Quản lý size</h4>

    <div class="card">
        <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <form method="get" action="<?= site_url('admin/sizes') ?>" class="d-flex gap-2">
                <input type="search" name="q" class="form-control" placeholder="Tìm theo tên hoặc mô tả..."
                    value="<?= esc($keyword) ?>">
                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= site_url('admin/sizes/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm size
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px">ID</th>
                        <th style="width:160px">Tên size</th>
                        <th>Mô tả</th>
                        <th class="text-center" style="width:130px">Biến thể</th>
                        <th class="text-end" style="width:130px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($sizes)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có size nào</td></tr>
                <?php endif ?>

                <?php foreach ($sizes as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><span class="badge text-bg-primary fs-6"><?= esc($s['name']) ?></span></td>
                        <td class="text-muted"><?= esc(mb_strimwidth($s['description'], 0, 90, '…')) ?></td>
                        <td class="text-center"><?= (int) $s['variantCount'] ?></td>
                        <td class="text-end">
                            <a href="<?= site_url('admin/sizes/edit/' . $s['id']) ?>"
                            class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>

                            <form action="<?= site_url('admin/sizes/delete/' . $s['id']) ?>" method="post"
                                class="d-inline"
                                onsubmit="return confirm('Xóa size &quot;<?= esc($s['name'], 'js') ?>&quot;?')">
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