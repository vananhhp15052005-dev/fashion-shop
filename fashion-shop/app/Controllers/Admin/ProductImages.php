<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ProductImageStorage;
use App\Models\ProductVariantImageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductImages extends BaseController
{
    public function upload(int $productId)
    {
        $db      = db_connect();
        $variant = $db->table('product_variants')
            ->where(['id' => (int) $this->request->getPost('variantId'), 'productId' => $productId])
            ->get()->getRowArray();
        if ($variant === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $storage = new ProductImageStorage();
        $files   = $this->request->getFileMultiple('images') ?? [];
        if (! $files) {
            return redirect()->back()->with('errors', ['Vui lòng chọn ảnh.']);
        }
        foreach ($files as $file) {
            if ($error = $storage->check($file)) {
                return redirect()->back()->with('errors', [$error]);
            }
        }

        // Ảnh thời trang thường dùng chung cho mọi size cùng màu
        $targets = [$variant['id']];
        if ($this->request->getPost('sameColor')) {
            $targets = array_column($db->table('product_variants')
                ->where(['productId' => $productId, 'colorId' => $variant['colorId']])
                ->get()->getResultArray(), 'id');
        }

        $model = new ProductVariantImageModel();
        foreach ($files as $file) {
            $url = $storage->store($file);
            foreach ($targets as $variantId) {
                $existing = $model->byVariant((int) $variantId);
                $model->insert([
                    'variantId' => $variantId,
                    'url'       => $url,
                    'isPrimary' => $existing === [],
                    'sortOrder' => $existing === [] ? 0 : max(array_column($existing, 'sortOrder')) + 1,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Đã tải ảnh lên.');
    }

    public function primary(int $productId, int $imageId)
    {
        $image = $this->find($productId, $imageId);
        (new ProductVariantImageModel())->setPrimary((int) $image['variantId'], $imageId);

        return redirect()->back()->with('success', 'Đã đặt ảnh chính.');
    }

    public function delete(int $productId, int $imageId)
    {
        $image = $this->find($productId, $imageId);
        $model = new ProductVariantImageModel();
        $model->delete($imageId);

        // Xóa ảnh chính thì đưa ảnh kế tiếp lên thay
        $rest = $model->byVariant((int) $image['variantId']);
        if ($image['isPrimary'] && $rest) {
            $model->setPrimary((int) $image['variantId'], (int) $rest[0]['id']);
        }
        (new ProductImageStorage())->deleteIfUnused($image['url']);

        return redirect()->back()->with('success', 'Đã xóa ảnh.');
    }

    /** Chỉ trả ảnh thuộc đúng sản phẩm đang sửa */
    private function find(int $productId, int $imageId): array
    {
        $image = db_connect()->table('product_variant_images img')
            ->select('img.*')
            ->join('product_variants pv', 'pv.id = img.variantId')
            ->where(['img.id' => $imageId, 'pv.productId' => $productId])
            ->get()->getRowArray();

        return $image ?? throw PageNotFoundException::forPageNotFound();
    }
}
