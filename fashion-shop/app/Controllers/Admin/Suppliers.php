<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupplierModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

class Suppliers extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $model   = new SupplierModel();

        if ($keyword !== '') {
            $model->groupStart()
                ->like('name', $keyword)
                ->orLike('phone', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $model->where('status', $status);
        }

        return view('admin/suppliers/index', [
            'suppliers' => $model->orderBy('id', 'DESC')->paginate(10),
            'pager'     => $model->pager,
            'keyword'   => $keyword,
            'status'    => $status,
        ]);
    }

    public function create()
    {
        return view('admin/suppliers/form', ['supplier' => null]);
    }

    public function store()
    {
        $model = new SupplierModel();
        if (! $model->insert($this->input())) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/suppliers')->with('success', 'Đã thêm nhà cung cấp.');
    }

    public function edit(int $id)
    {
        return view('admin/suppliers/form', ['supplier' => $this->find($id)]);
    }

    public function update(int $id)
    {
        $this->find($id);
        $model = new SupplierModel();
        if (! $model->update($id, $this->input())) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/suppliers')->with('success', 'Đã cập nhật nhà cung cấp.');
    }

    public function delete(int $id)
    {
        $this->find($id);
        $message = 'Không thể xóa vì nhà cung cấp đã có dữ liệu liên quan. Hãy chuyển sang "Ngừng hợp tác".';

        try {
            $deleted = (new SupplierModel())->delete($id);
        } catch (DatabaseException $e) {
            // Thường do khóa ngoại (phiếu nhập hàng) chặn
            log_message('error', $e->getMessage());
            $deleted = false;
        }

        // Khi DBDebug = false, lỗi không ném exception mà trả về false
        return redirect()->to('admin/suppliers')
            ->with($deleted ? 'success' : 'error', $deleted ? 'Đã xóa nhà cung cấp.' : $message);
    }

    private function input(): array
    {
        return [
            'name'    => trim((string) $this->request->getPost('name')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'email'   => trim((string) $this->request->getPost('email')),
            'address' => trim((string) $this->request->getPost('address')),
            'status'  => $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active',
        ];
    }

    private function find(int $id): array
    {
        return (new SupplierModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
