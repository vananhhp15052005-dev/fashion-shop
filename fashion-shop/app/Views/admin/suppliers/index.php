<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>Nhà cung cấp<?= $this->endSection() ?>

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
                <a href="<?= site_url('admin/suppliers') ?>" class="text-decoration-none">Nhà cung cấp</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Tìm kiếm: “<?= esc($keyword) ?>”</li>
        <?php else: ?>
            <li class="breadcrumb-item active" aria-current="page">Nhà cung cấp</li>
        <?php endif ?>
    </ol>
</nav>

<div class="vstack gap-3">
    <h4 class="mb-1 fw-bold">Quản lý nhà cung cấp</h4>
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <form method="get" action="<?= site_url('admin/suppliers') ?>" class="d-flex gap-2">
                <input type="search" name="q" class="form-control" placeholder="Tên, SĐT hoặc email..."
                    value="<?= esc($keyword) ?>">
                <select name="status" class="form-select w-auto">
                    <option value="">Mọi trạng thái</option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Đang hợp tác</option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Ngừng hợp tác</option>
                </select>
                <button class="btn btn-outline-secondary" type="submit" title="Tìm"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= site_url('admin/suppliers/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Thêm nhà cung cấp
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px">ID</th>
                        <th>Nhà cung cấp</th>
                        <th>Liên hệ</th>
                        <th>Địa chỉ</th>
                        <th style="width:140px">Trạng thái</th>
                        <th class="text-end" style="width:130px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($suppliers)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có nhà cung cấp nào</td></tr>
                <?php endif ?>

                <?php foreach ($suppliers as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td class="fw-semibold"><?= esc($s['name']) ?></td>
                        <td>
                            <div><i class="bi bi-telephone me-1"></i><?= esc($s['phone']) ?></div>
                            <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?= esc($s['email']) ?></div>
                        </td>
                        <td><?= esc($s['address']) ?></td>
                        <td>
                            <?php if ($s['status'] === 'active'): ?>
                                <span class="badge text-bg-success">Đang hợp tác</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Ngừng hợp tác</span>
                            <?php endif ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url('admin/suppliers/edit/' . $s['id']) ?>"
                                class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>

                            <form action="<?= site_url('admin/suppliers/delete/' . $s['id']) ?>" method="post"
                                class="d-inline"
                                onsubmit="return confirm('Xóa nhà cung cấp &quot;<?= esc($s['name'], 'js') ?>&quot;?')">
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
            <?= $pager->only(['q', 'status'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
