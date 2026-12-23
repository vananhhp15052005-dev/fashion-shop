<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ColorModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Colors extends BaseController
{
    public function index()
    {
        $model   = model(ColorModel::class);
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/colors/index', [
            'colors'  => $model->listWithUsage($keyword),
            'pager'   => $model->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/colors/form', ['color' => null]);
    }

    public function store()
    {
        $model = model(ColorModel::class);

        if ($model->insert($this->payload()) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/colors')->with('success', 'Đã thêm màu sắc');
    }

    public function edit(int $id)
    {
        $color = model(ColorModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/colors/form', ['color' => $color]);
    }

    public function update(int $id)
    {
        $model = model(ColorModel::class);
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $data       = $this->payload();
        $data['id'] = $id;   // để placeholder {id} của rule is_unique hoạt động

        if ($model->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/colors')->with('success', 'Đã cập nhật màu sắc');
    }

    public function delete(int $id)
    {
        $model = model(ColorModel::class);
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $used = $model->countVariants($id);
        if ($used > 0) {
            return redirect()->back()->with('error', "Không thể xóa: màu này đang được dùng ở {$used} biến thể sản phẩm");
        }

        $model->delete($id);

        return redirect()->to('admin/colors')->with('success', 'Đã xóa màu sắc');
    }

    private function payload(): array
    {
        $code = strtoupper(trim((string) $this->request->getPost('colorCode')));

        // Cho phép người dùng gõ thiếu dấu #
        if ($code !== '' && $code[0] !== '#') {
            $code = '#' . $code;
        }

        return [
            'name'      => trim((string) $this->request->getPost('name')),
            'colorCode' => $code,
        ];
    }
}