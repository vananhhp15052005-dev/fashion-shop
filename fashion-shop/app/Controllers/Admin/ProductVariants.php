<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductVariants extends BaseController
{
    /** Sinh biến thể theo ma trận màu x size */
    public function generate(int $productId)
    {
        $this->assertProduct($productId);

        $sizeIds  = array_unique(array_map('intval', (array) $this->request->getPost('sizes')));
        $colorIds = array_unique(array_map('intval', (array) $this->request->getPost('colors')));
        $price    = (string) $this->request->getPost('price');
        $sale     = (string) $this->request->getPost('salePrice');
        $sale     = $sale === '' ? $price : $sale;
        $stock    = (string) $this->request->getPost('stock');

        if (! $sizeIds || ! $colorIds) {
            return $this->fail(['Chọn ít nhất 1 size và 1 màu.']);
        }
        if (! is_numeric($price) || ! is_numeric($sale) || $price < 0 || $sale < 0 || $sale > $price) {
            return $this->fail(['Giá không hợp lệ (giá bán không được lớn hơn giá niêm yết).']);
        }
        if (! ctype_digit($stock)) {
            return $this->fail(['Tồn kho phải là số nguyên không âm.']);
        }

        $db      = db_connect();
        $model   = new ProductVariantModel();
        $created = 0;
        $db->transBegin();

        foreach ($colorIds as $colorId) {
            foreach ($sizeIds as $sizeId) {
                $key = ['productId' => $productId, 'sizeId' => $sizeId, 'colorId' => $colorId];
                if ($db->table('product_variants')->where($key)->countAllResults() > 0) {
                    continue; // tổ hợp đã tồn tại
                }
                $id = $model->insert($key + [
                    'sku'       => "SP{$productId}-C{$colorId}-S{$sizeId}",
                    'price'     => $price,
                    'salePrice' => $sale,
                    'status'    => 'active',
                ]);
                if (! $id) {
                    $db->transRollback();

                    return $this->fail($model->errors() ?: ['Không tạo được biến thể.']);
                }
                $db->table('inventories')->insert(['variantId' => $id, 'quantity' => (int) $stock]);
                $created++;
            }
        }

        if (! $db->transStatus()) {
            $db->transRollback();

            return $this->fail(['Lỗi cơ sở dữ liệu, chưa tạo biến thể nào.']);
        }
        $db->transCommit();

        return redirect()->back()->with('success', "Đã tạo {$created} biến thể mới.");
    }

    /** Lưu cả bảng biến thể một lần */
    public function update(int $productId)
    {
        $this->assertProduct($productId);

        $rows   = (array) $this->request->getPost('variants');
        $db     = db_connect();
        $model  = new ProductVariantModel();
        $errors = [];
        $db->transBegin();

        foreach ($rows as $id => $row) {
            $id = (int) $id;
            // Chặn sửa biến thể của sản phẩm khác
            if ($db->table('product_variants')->where(['id' => $id, 'productId' => $productId])->countAllResults() === 0) {
                continue;
            }

            $sku   = trim((string) ($row['sku'] ?? ''));
            $price = (string) ($row['price'] ?? '');
            $sale  = (string) ($row['salePrice'] ?? '');
            $stock = (string) ($row['stock'] ?? '');
            $old   = (string) ($row['oldStock'] ?? '');

            if (! is_numeric($price) || ! is_numeric($sale) || $sale > $price || ! ctype_digit($stock)) {
                $errors[] = "{$sku}: giá hoặc tồn kho không hợp lệ.";
                continue;
            }

            $ok = $model->update($id, [
                'id'        => $id, // cho placeholder {id} trong rule is_unique
                'sku'       => $sku,
                'price'     => $price,
                'salePrice' => $sale,
                'status'    => ($row['status'] ?? '') === 'active' ? 'active' : 'inactive',
            ]);
            if (! $ok) {
                foreach ($model->errors() as $message) {
                    $errors[] = "{$sku}: {$message}";
                }
                continue;
            }

            // Chỉ ghi tồn kho khi admin thực sự sửa, và số cũ chưa bị đơn hàng làm thay đổi
            if ($stock === $old) {
                continue;
            }
            $inventory = $db->table('inventories')->where('variantId', $id);
            if ($inventory->countAllResults(false) === 0) {
                $inventory->resetQuery();
                $db->table('inventories')->insert(['variantId' => $id, 'quantity' => (int) $stock]);
                continue;
            }
            $inventory->where('quantity', (int) $old)->update(['quantity' => (int) $stock]);
            if ($db->affectedRows() === 0) {
                $errors[] = "{$sku}: tồn kho vừa thay đổi, hãy tải lại trang rồi nhập lại.";
            }
        }

        if ($errors || ! $db->transStatus()) {
            $db->transRollback();

            return $this->fail($errors ?: ['Lỗi cơ sở dữ liệu.']);
        }
        $db->transCommit();

        return redirect()->back()->with('success', 'Đã lưu biến thể.');
    }

    private function assertProduct(int $id): void
    {
        if ((new ProductModel())->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function fail(array $errors)
    {
        return redirect()->back()->withInput()->with('errors', $errors);
    }
}
