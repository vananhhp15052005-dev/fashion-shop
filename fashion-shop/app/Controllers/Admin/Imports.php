<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ImportReceiptItemModel;
use App\Models\ImportReceiptModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Imports extends BaseController
{
    // Chỉ đi tiếp, không quay lại. "completed" là trạng thái cuối.
    private const NEXT = [
        'pending'    => ['processing', 'completed'],
        'processing' => ['completed'],
        'completed'  => [],
    ];

    public function index()
    {
        $keyword  = trim((string) $this->request->getGet('q'));
        $status   = (string) $this->request->getGet('status');
        $supplier = (int) $this->request->getGet('supplier');

        $model = new ImportReceiptModel();
        $model->select('import_receipts.*, suppliers.name AS supplierName')
            ->join('suppliers', 'suppliers.id = import_receipts.supplierId', 'left')
            ->orderBy('import_receipts.id', 'DESC');

        if ($keyword !== '') {
            $model->like('import_receipts.code', $keyword);
        }
        if (isset(self::NEXT[$status])) {
            $model->where('import_receipts.status', $status);
        }
        if ($supplier > 0) {
            $model->where('import_receipts.supplierId', $supplier);
        }

        return view('admin/imports/index', [
            'receipts'  => $model->paginate(10),
            'pager'     => $model->pager,
            'keyword'   => $keyword,
            'status'    => $status,
            'supplier'  => $supplier,
            'suppliers' => db_connect()->table('suppliers')->orderBy('name')->get()->getResultArray(),
        ]);
    }

    public function show(int $id)
    {
        return view('admin/imports/show', [
            'receipt' => $this->find($id),
            'items'   => $this->items($id),
            'next'    => self::NEXT,
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        $receipt = $this->find($id);
        if ($receipt['status'] === 'completed') {
            return redirect()->to("admin/imports/{$id}")->with('error', 'Phiếu đã hoàn thành, không thể sửa.');
        }

        return $this->form($receipt);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        $this->find($id);

        return $this->save($id);
    }

    public function status(int $id)
    {
        $this->find($id);
        $to = (string) $this->request->getPost('status');
        $db = db_connect();
        $db->transBegin();

        // Khóa phiếu: bấm 2 lần cũng không cộng tồn kho 2 lần
        $current = $this->lockStatus($id);
        if (! in_array($to, self::NEXT[$current] ?? [], true)) {
            $db->transRollback();

            return redirect()->to("admin/imports/{$id}")->with('error', 'Không thể chuyển sang trạng thái này.');
        }

        if ($to === 'completed') {
            $items = $this->items($id);
            if (! $items) {
                $db->transRollback();

                return redirect()->to("admin/imports/{$id}")->with('error', 'Phiếu chưa có sản phẩm.');
            }
            foreach ($items as $item) {
                (new \App\Models\InventoryModel())->increase((int) $item['variantId'], (int) $item['quantity']);
            }
        }

        $db->table('import_receipts')->where('id', $id)->update(['status' => $to]);

        if (! $db->transStatus()) {
            $db->transRollback();

            return redirect()->to("admin/imports/{$id}")->with('error', 'Lỗi cơ sở dữ liệu, chưa thay đổi gì.');
        }
        $db->transCommit();

        return redirect()->to("admin/imports/{$id}")->with(
            'success',
            $to === 'completed' ? 'Đã hoàn thành phiếu và cộng tồn kho.' : 'Đã chuyển sang đang xử lý.'
        );
    }

    public function delete(int $id)
    {
        $this->find($id);
        $db = db_connect();
        $db->transBegin();

        if ($this->lockStatus($id) !== 'pending') {
            $db->transRollback();

            return redirect()->to('admin/imports')->with('error', 'Chỉ xóa được phiếu đang chờ.');
        }
        $db->table('import_receipt_items')->where('importReceiptId', $id)->delete();
        $db->table('import_receipts')->where('id', $id)->delete();

        if (! $db->transStatus()) {
            $db->transRollback();

            return redirect()->to('admin/imports')->with('error', 'Không xóa được phiếu.');
        }
        $db->transCommit();

        return redirect()->to('admin/imports')->with('success', 'Đã xóa phiếu nhập.');
    }

    private function save(?int $id)
    {
        [$items, $errors] = $this->readItems();
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $data = [
            'supplierId'  => $this->request->getPost('supplierId'),
            'code'        => trim((string) $this->request->getPost('code')),
            'note'        => trim((string) $this->request->getPost('note')),
            'totalAmount' => array_sum(array_column($items, 'subtotal')), // server tự tính
        ];

        $db      = db_connect();
        $model   = new ImportReceiptModel();
        $details = new ImportReceiptItemModel();
        $db->transBegin();

        if ($id === null) {
            $id = $model->insert($data + ['status' => 'pending']);
            if (! $id) {
                $db->transRollback();

                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
        } else {
            if ($this->lockStatus($id) === 'completed') {
                $db->transRollback();

                return redirect()->to("admin/imports/{$id}")->with('error', 'Phiếu đã hoàn thành, không thể sửa.');
            }
            // 'id' dùng cho placeholder {id} trong rule is_unique
            if (! $model->update($id, $data + ['id' => $id])) {
                $db->transRollback();

                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
            $db->table('import_receipt_items')->where('importReceiptId', $id)->delete();
        }

        foreach ($items as $item) {
            if (! $details->insert($item + ['importReceiptId' => $id])) {
                $db->transRollback();

                return redirect()->back()->withInput()->with('errors', $details->errors());
            }
        }

        if (! $db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('errors', ['Lỗi cơ sở dữ liệu, chưa lưu được phiếu.']);
        }
        $db->transCommit();

        return redirect()->to("admin/imports/{$id}")->with('success', 'Đã lưu phiếu nhập.');
    }

    /** @return array{0: list<array>, 1: list<string>} */
    private function readItems(): array
    {
        $items  = [];
        $errors = [];
        $seen   = [];

        foreach ((array) $this->request->getPost('items') as $row) {
            $variantId = (int) ($row['variantId'] ?? 0);
            $quantity  = (string) ($row['quantity'] ?? '');
            $price     = (string) ($row['unitPrice'] ?? '');

            if ($variantId <= 0 || ! ctype_digit($quantity) || (int) $quantity < 1 || ! is_numeric($price) || $price < 0) {
                $errors[] = 'Mỗi dòng cần chọn sản phẩm, số lượng > 0 và đơn giá không âm.';
                break;
            }
            if (isset($seen[$variantId])) {
                $errors[] = 'Một biến thể bị chọn nhiều lần, hãy gộp số lượng vào một dòng.';
                break;
            }
            $seen[$variantId] = true;
            $items[]          = [
                'variantId' => $variantId,
                'quantity'  => (int) $quantity,
                'unitPrice' => $price,
                'subtotal'  => round((int) $quantity * (float) $price, 2),
            ];
        }

        if (! $items && ! $errors) {
            $errors[] = 'Phiếu nhập cần ít nhất 1 sản phẩm.';
        }

        return [$items, $errors];
    }

    private function lockStatus(int $id): ?string
    {
        $db  = db_connect();
        $sql = 'SELECT status FROM ' . $db->prefixTable('import_receipts') . ' WHERE id = ?';
        if ($db->DBDriver === 'MySQLi') {
            $sql .= ' FOR UPDATE';
        }

        return $db->query($sql, [$id])->getRowArray()['status'] ?? null;
    }

    private function form(?array $receipt)
    {
        $db        = db_connect();
        $suppliers = $db->table('suppliers')->where('status', 'active');
        if ($receipt) {
            $suppliers->orWhere('id', $receipt['supplierId']); // giữ NCC cũ dù đã ngừng hợp tác
        }

        return view('admin/imports/form', [
            'receipt'   => $receipt,
            'items'     => $receipt ? $this->items((int) $receipt['id']) : [],
            'suppliers' => $suppliers->orderBy('name')->get()->getResultArray(),
            'variants'  => $db->table('product_variants pv')
                ->select('pv.id, pv.sku, p.name AS productName, c.name AS colorName, s.name AS sizeName')
                ->join('products p', 'p.id = pv.productId')
                ->join('colors c', 'c.id = pv.colorId')
                ->join('sizes s', 's.id = pv.sizeId')
                ->orderBy('p.name')->orderBy('c.name')->orderBy('s.id')
                ->get()->getResultArray(),
        ]);
    }

    private function items(int $id): array
    {
        return db_connect()->table('import_receipt_items i')
            ->select('i.*, pv.sku, p.name AS productName, c.name AS colorName, s.name AS sizeName')
            ->join('product_variants pv', 'pv.id = i.variantId')
            ->join('products p', 'p.id = pv.productId')
            ->join('colors c', 'c.id = pv.colorId')
            ->join('sizes s', 's.id = pv.sizeId')
            ->where('i.importReceiptId', $id)
            ->orderBy('i.id')
            ->get()->getResultArray();
    }

    private function find(int $id): array
    {
        $receipt = (new ImportReceiptModel())
            ->select('import_receipts.*, suppliers.name AS supplierName')
            ->join('suppliers', 'suppliers.id = import_receipts.supplierId', 'left')
            ->where('import_receipts.id', $id)
            ->first();

        return $receipt ?? throw PageNotFoundException::forPageNotFound();
    }
}
