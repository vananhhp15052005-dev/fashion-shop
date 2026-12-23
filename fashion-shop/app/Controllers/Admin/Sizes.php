<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SizeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sizes extends BaseController
{
    public function index()
    {
        $model   = model(SizeModel::class);
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/sizes/index', [
            'sizes'   => $model->listWithUsage($keyword),
            'pager'   => $model->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/sizes/form', ['size' => null]);
    }

    public function store()
    {
        $model = model(SizeModel::class);

        if ($model->insert($this->payload()) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/sizes')->with('success', 'Đã thêm size');
    }

    public function edit(int $id)
    {
        $size = model(SizeModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/sizes/form', ['size' => $size]);
    }

    public function update(int $id)
    {
        $model = model(SizeModel::class);
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $data       = $this->payload();
        $data['id'] = $id;   // để placeholder {id} trong rule is_unique nhận đúng bản ghi đang sửa

        if ($model->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/sizes')->with('success', 'Đã cập nhật size');
    }

    public function delete(int $id)
    {
        $model = model(SizeModel::class);
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $used = $model->countVariants($id);
        if ($used > 0) {
            return redirect()->back()->with('error', "Không thể xóa: size này đang được dùng ở {$used} biến thể sản phẩm");
        }

        $model->delete($id);

        return redirect()->to('admin/sizes')->with('success', 'Đã xóa size');
    }

    // Gom và chuẩn hóa dữ liệu từ form
    private function payload(): array
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ];
    }
}