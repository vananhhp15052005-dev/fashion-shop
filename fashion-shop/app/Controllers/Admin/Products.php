<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ProductImageStorage;
use App\Models\ProductModel;
use App\Models\ProductVariantImageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Products extends BaseController
{
    private const LOW_STOCK = 5;

    public function index()
    {
        $db      = db_connect();
        $filters = [
            'q'        => trim((string) $this->request->getGet('q')),
            'category' => (int) $this->request->getGet('category'),
            'status'   => (string) $this->request->getGet('status'),
            'stock'    => (string) $this->request->getGet('stock'),
        ];

        // Tổng tồn của các biến thể đang bán
        $stockSql = "(SELECT COALESCE(SUM(i.quantity), 0) FROM product_variants pv
                      JOIN inventories i ON i.variantId = pv.id
                      WHERE pv.productId = products.id AND pv.status = 'active')";

        $model = new ProductModel();
        $model->select("products.*, categories.name AS categoryName,
                        COUNT(v.id) AS variantCount, MIN(v.salePrice) AS minPrice,
                        MAX(v.salePrice) AS maxPrice, {$stockSql} AS stock", false)
            ->join('categories', 'categories.id = products.categoryId', 'left')
            ->join('product_variants v', "v.productId = products.id AND v.status = 'active'", 'left')
            ->groupBy('products.id, categories.name')
            ->orderBy('products.id', 'DESC');

        if ($filters['q'] !== '') {
            $like = "'%" . $db->escapeLikeString($filters['q']) . "%' ESCAPE '!'";
            $model->groupStart()
                ->like('products.name', $filters['q'])
                ->orWhere("products.id IN (SELECT productId FROM product_variants WHERE sku LIKE {$like})", null, false)
                ->groupEnd();
        }
        if ($filters['category'] > 0) {
            $model->where('products.categoryId', $filters['category']);
        }
        if (in_array($filters['status'], ['active', 'inactive'], true)) {
            $model->where('products.status', $filters['status']);
        }
        if ($filters['stock'] === 'out') {
            $model->where("{$stockSql} = 0", null, false);
        } elseif ($filters['stock'] === 'low') {
            $model->where("{$stockSql} BETWEEN 1 AND " . self::LOW_STOCK, null, false);
        }

        return view('admin/products/index', [
            'products'   => $model->paginate(15),
            'pager'      => $model->pager,
            'filters'    => $filters,
            'lowStock'   => self::LOW_STOCK,
            'categories' => $this->categories(),
            'stats'      => [
                'total'    => $db->table('products')->countAllResults(),
                'active'   => $db->table('products')->where('status', 'active')->countAllResults(),
                'variants' => $db->table('product_variants')->countAllResults(),
            ],
        ]);
    }

    public function new()
    {
        return view('admin/products/form', ['product' => null, 'categories' => $this->categories()]);
    }

    public function create()
    {
        $storage = new ProductImageStorage();
        $file    = $this->request->getFile('image');
        if ($error = $storage->check($file)) {
            return redirect()->back()->withInput()->with('errors', [$error]);
        }

        $data  = $this->input() + ['image' => 'pending'];
        $model = new ProductModel();
        // Kiểm tra dữ liệu trước khi lưu file, tránh sinh file rác
        if (! $model->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        $data['image'] = $storage->store($file);
        $id = $model->insert($data);
        if (! $id) {
            $storage->deleteIfUnused($data['image']);

            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to("admin/products/{$id}/edit")->with('success', 'Đã tạo sản phẩm. Hãy thêm size và màu.');
    }

    public function edit(int $id)
    {
        $product = $this->find($id);
        $db      = db_connect();

        // Trang admin cần cả biến thể đang ẩn (byProduct() chỉ trả biến thể active)
        $variants = $db->table('product_variants pv')
            ->select('pv.*, s.name AS sizeName, c.name AS colorName, c.colorCode, COALESCE(i.quantity, 0) AS stock')
            ->join('sizes s', 's.id = pv.sizeId')
            ->join('colors c', 'c.id = pv.colorId')
            ->join('inventories i', 'i.variantId = pv.id', 'left')
            ->where('pv.productId', $id)
            ->orderBy('c.name')->orderBy('s.id')
            ->get()->getResultArray();

        $imageModel = new ProductVariantImageModel();
        $images     = [];
        foreach ($variants as $v) {
            $images[$v['id']] = $imageModel->byVariant((int) $v['id']);
        }

        return view('admin/products/form', [
            'product'    => $product,
            'categories' => $this->categories(),
            'variants'   => $variants,
            'images'     => $images,
            'sizes'      => $db->table('sizes')->orderBy('id')->get()->getResultArray(),
            'colors'     => $db->table('colors')->orderBy('name')->get()->getResultArray(),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->find($id);
        $model   = new ProductModel();
        $storage = new ProductImageStorage();
        $data    = $this->input() + ['image' => $product['image']];

        if (! $model->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        $file = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if ($error = $storage->check($file)) {
                return redirect()->back()->withInput()->with('errors', [$error]);
            }
            $data['image'] = $storage->store($file);
        }

        if (! $model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
        if ($data['image'] !== $product['image']) {
            $storage->deleteIfUnused($product['image']);
        }

        return redirect()->to("admin/products/{$id}/edit")->with('success', 'Đã lưu sản phẩm.');
    }

    /** Ẩn/hiện thay vì xóa, để không làm hỏng đơn hàng cũ */
    public function toggle(int $id)
    {
        $product = $this->find($id);
        $status  = $product['status'] === 'active' ? 'inactive' : 'active';
        (new ProductModel())->update($id, ['status' => $status]);

        return redirect()->back()->with('success', $status === 'active' ? 'Đã mở bán.' : 'Đã ngừng bán.');
    }

    private function input(): array
    {
        return [
            'categoryId'  => $this->request->getPost('categoryId'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'status'      => $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active',
        ];
    }

    private function find(int $id): array
    {
        return (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function categories(): array
    {
        return db_connect()->table('categories')->orderBy('name')->get()->getResultArray();
    }
}
