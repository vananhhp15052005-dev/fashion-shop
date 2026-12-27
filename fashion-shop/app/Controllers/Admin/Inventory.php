<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InventoryModel;
use App\Models\ProductVariantModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Inventory extends BaseController
{
    private const LOW_STOCK = 5;
    private const MAX_QTY   = 1000000;

    public function index()
    {
        $keyword  = trim((string) $this->request->getGet('q'));
        $category = (int) $this->request->getGet('category');
        $stock    = (string) $this->request->getGet('stock');
        $db       = db_connect();

        // Lấy từ biến thể để thấy cả biến thể chưa có dòng tồn kho (= 0)
        $model = new ProductVariantModel();
        $model->select('product_variants.id, product_variants.sku, product_variants.status,
                        products.name AS productName, products.image, categories.name AS categoryName,
                        colors.name AS colorName, colors.colorCode, sizes.name AS sizeName,
                        COALESCE(inventories.quantity, 0) AS quantity', false)
            ->join('products', 'products.id = product_variants.productId')
            ->join('categories', 'categories.id = products.categoryId', 'left')
            ->join('colors', 'colors.id = product_variants.colorId')
            ->join('sizes', 'sizes.id = product_variants.sizeId')
            ->join('inventories', 'inventories.variantId = product_variants.id', 'left');

        if ($keyword !== '') {
            $model->groupStart()
                ->like('products.name', $keyword)
                ->orLike('product_variants.sku', $keyword)
                ->groupEnd();
        }
        if ($category > 0) {
            $model->where('products.categoryId', $category);
        }
        if ($stock === 'out') {
            $model->where('COALESCE(inventories.quantity, 0) = 0', null, false);
        } elseif ($stock === 'low') {
            $model->where('COALESCE(inventories.quantity, 0) BETWEEN 1 AND ' . self::LOW_STOCK, null, false);
        }

        $stats = $db->table('product_variants pv')
            ->select('COUNT(pv.id) AS variants, COALESCE(SUM(i.quantity), 0) AS units,
                      SUM(CASE WHEN COALESCE(i.quantity, 0) = 0 THEN 1 ELSE 0 END) AS outStock,
                      SUM(CASE WHEN i.quantity BETWEEN 1 AND ' . self::LOW_STOCK . ' THEN 1 ELSE 0 END) AS lowStock', false)
            ->join('inventories i', 'i.variantId = pv.id', 'left')
            ->get()->getRowArray();

        return view('admin/inventory/index', [
            'rows'       => $model->orderBy('quantity', 'ASC')->orderBy('product_variants.id', 'ASC')->paginate(15),
            'pager'      => $model->pager,
            'stats'      => $stats,
            'keyword'    => $keyword,
            'category'   => $category,
            'stock'      => $stock,
            'lowStock'   => self::LOW_STOCK,
            'categories' => $db->table('categories')->orderBy('name')->get()->getResultArray(),
        ]);
    }

    public function adjust(int $variantId)
    {
        if ((new ProductVariantModel())->find($variantId) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $mode = (string) $this->request->getPost('mode');
        $qty  = (string) $this->request->getPost('quantity');

        if (! in_array($mode, ['increase', 'decrease', 'set'], true) || ! ctype_digit($qty) || (int) $qty > self::MAX_QTY) {
            return $this->fail('Số lượng phải là số nguyên từ 0 đến ' . number_format(self::MAX_QTY, 0, ',', '.') . '.');
        }
        $qty = (int) $qty;
        if ($mode !== 'set' && $qty === 0) {
            return $this->fail('Số lượng cần cộng hoặc trừ phải lớn hơn 0.');
        }

        $inventory = new InventoryModel();

        if ($mode === 'increase') {
            $inventory->increase($variantId, $qty);
        } elseif ($mode === 'decrease') {
            if (! $inventory->decrease($variantId, $qty)) {
                return $this->fail('Không đủ hàng trong kho để trừ.');
            }
        } elseif ($inventory->where('variantId', $variantId)->first() === null) {
            $inventory->insert(['variantId' => $variantId, 'quantity' => $qty]);
        } else {
            // Kiểm kê: chỉ ghi đè khi tồn kho vẫn bằng số admin đã nhìn thấy
            $old = (int) $this->request->getPost('oldQuantity');
            if ($qty !== $old) {
                $db = db_connect();
                $db->table('inventories')->where(['variantId' => $variantId, 'quantity' => $old])->update(['quantity' => $qty]);
                if ($db->affectedRows() === 0) {
                    return $this->fail('Tồn kho vừa thay đổi, hãy kiểm tra số mới rồi nhập lại.');
                }
            }
        }

        return redirect()->back()->with('success', 'Đã cập nhật tồn kho.');
    }

    private function fail(string $message)
    {
        return redirect()->back()->with('errors', [$message]);
    }
}
