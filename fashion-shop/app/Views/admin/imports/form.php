<?= $this->extend('layouts/admin') ?>
<?= $this->section('title') ?><?= $receipt ? 'Sửa phiếu nhập' : 'Tạo phiếu nhập' ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= site_url('admin') ?>" class="text-decoration-none"><i class="bi bi-house-door me-1"></i>Tổng quan</a>
        </li>
        <li class="breadcrumb-item"><a href="<?= site_url('admin/imports') ?>" class="text-decoration-none">Nhập hàng</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $receipt ? esc($receipt['code']) : 'Tạo phiếu' ?></li>
    </ol>
</nav>
<?php
    $rows = array_values((array) (old('items', null, false) ?? $items));
    $rows = $rows ?: [['variantId' => '', 'quantity' => 1, 'unitPrice' => '']];
?>

<h4 class="mb-3 fw-bold"><?= $receipt ? 'Sửa phiếu nhập' : 'Tạo phiếu nhập' ?></h4>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session('errors') as $error): ?><div><?= esc($error) ?></div><?php endforeach ?>
    </div>
<?php endif ?>
<!-- bắt lỗi -->
<?php if (session('errors') || session('error')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) (session('errors') ?: session('error')) as $error): ?>
            <div><?= esc($error) ?></div>
        <?php endforeach ?>
    </div>
<?php endif ?>

<form method="post" action="<?= site_url($receipt ? 'admin/imports/update/' . $receipt['id'] : 'admin/imports/store') ?>">
    <?= csrf_field() ?>
    <div class="card shadow-sm p-3 mb-3">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Mã phiếu</label>
                <input class="form-control" name="code" maxlength="100" required
                    value="<?= esc(old('code', $receipt['code'] ?? 'PN' . date('ymdHis'), false), 'attr') ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Nhà cung cấp</label>
                <select class="form-select" name="supplierId" required>
                    <option value="">-- Chọn nhà cung cấp --</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= old('supplierId', $receipt['supplierId'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= esc($s['name']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Ghi chú</label>
                <textarea class="form-control" name="note" rows="2"><?= esc(old('note', $receipt['note'] ?? '', false)) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th style="min-width:280px">Sản phẩm (màu / size)</th><th style="width:120px">Số lượng</th><th style="width:170px">Đơn giá nhập</th><th class="text-end" style="width:160px">Thành tiền</th><th style="width:60px"></th></tr>
                </thead>
                <tbody id="rows">
                <?php foreach ($rows as $n => $row): ?>
                    <tr>
                        <td><select class="form-select" name="items[<?= $n ?>][variantId]" required>
                            <option value="">-- Chọn sản phẩm --</option>
                            <?php foreach ($variants as $v): ?>
                                <option value="<?= $v['id'] ?>" <?= ($row['variantId'] ?? '') == $v['id'] ? 'selected' : '' ?>><?= esc("{$v['productName']} - {$v['colorName']} / {$v['sizeName']} ({$v['sku']})") ?></option>
                            <?php endforeach ?>
                        </select></td>
                        <td><input type="number" class="form-control qty" name="items[<?= $n ?>][quantity]" min="1" step="1" required value="<?= esc($row['quantity'] ?? 1, 'attr') ?>"></td>
                        <td><input type="number" class="form-control price" name="items[<?= $n ?>][unitPrice]" min="0" step="any" required value="<?= esc($row['unitPrice'] ?? '', 'attr') ?>"></td>
                        <td class="text-end subtotal"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger remove" title="Xóa"><i class="bi bi-x-lg"></i></button></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-outline-secondary" id="add"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm</button>
            <div class="fs-5">Tổng tiền: <strong id="total">0₫</strong></div>
        </div>
    </div>

    <button class="btn btn-primary">Lưu phiếu</button>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/imports') ?>">Hủy</a>
</form>

<script>
(() => {
    const body = document.getElementById('rows');
    const money = n => Math.round(n).toLocaleString('vi-VN') + '₫';
    let next = <?= count($rows) ?>;

    function recalc() {
        let total = 0;
        body.querySelectorAll('tr').forEach(tr => {
            const sub = (+tr.querySelector('.qty').value || 0) * (+tr.querySelector('.price').value || 0);
            tr.querySelector('.subtotal').textContent = money(sub);
            total += sub;
        });
        document.getElementById('total').textContent = money(total);
    }

    document.getElementById('add').addEventListener('click', () => {
        const tr = body.rows[0].cloneNode(true);
        tr.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace(/items\[\d+\]/, `items[${next}]`);
            el.value = el.classList.contains('qty') ? 1 : '';
        });
        next++;
        body.appendChild(tr);
        recalc();
    });

    body.addEventListener('click', e => {
        const button = e.target.closest('.remove');
        if (button && body.rows.length > 1) {
            button.closest('tr').remove();
            recalc();
        }
    });
    body.addEventListener('input', recalc);
    recalc();
})();
</script>
<?= $this->endSection() ?>
