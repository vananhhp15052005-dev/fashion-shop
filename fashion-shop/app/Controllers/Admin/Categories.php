<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Categories extends BaseController
{
    public function index()
    {
        $model   = model(CategoryModel::class);
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/categories/index', [
            'categories' => $model->listWithParent($keyword),
            'pager'      => $model->pager,
            'keyword'    => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/categories/form', [
            'category' => null,
            'parents'  => model(CategoryModel::class)->selectableParents(),
        ]);
    }

    public function store()
    {
        $model = model(CategoryModel::class);

        if ($model->insert($this->payload()) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/categories')->with('success', 'Đã thêm danh mục');
    }

    public function edit(int $id)
    {
        $model    = model(CategoryModel::class);
        $category = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        // Không cho chọn chính nó hoặc con cháu của nó làm cha
        $exclude = array_merge([$id], $model->descendantIds($id));

        return view('admin/categories/form', [
            'category' => $category,
            'parents'  => $model->selectableParents($exclude),
        ]);
    }

    public function update(int $id)
    {
        $model = model(CategoryModel::class);
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $data     = $this->payload();
        $parentId = $data['parentId'];

        // Chặn tạo vòng lặp: cha không được là chính nó hoặc con cháu của nó
        if ($parentId !== null && ($parentId === $id || in_array($parentId, $model->descendantIds($id), true))) {
            return redirect()->back()->withInput()
                ->with('errors', ['parentId' => 'Danh mục cha không hợp lệ']);
        }

        if ($model->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/categories')->with('success', 'Đã cập nhật danh mục');
    }

    public function delete(int $id)
    {
        $model = model(CategoryModel::class);
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        if ($model->countChildren($id) > 0) {
            return redirect()->back()->with('error', 'Không thể xóa: danh mục này còn danh mục con');
        }
        if ($model->countProducts($id) > 0) {
            return redirect()->back()->with('error', 'Không thể xóa: danh mục này còn sản phẩm');
        }

        $model->delete($id);

        return redirect()->to('admin/categories')->with('success', 'Đã xóa danh mục');
    }

    // Gom và chuẩn hóa dữ liệu từ form
    private function payload(): array
    {
        $parentId    = $this->request->getPost('parentId');
        $description = trim((string) $this->request->getPost('description'));

        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => $description !== '' ? $description : null,   // trước đây là 'Description'
            'parentId'    => ($parentId === null || $parentId === '') ? null : (int) $parentId,
        ];
    }
}