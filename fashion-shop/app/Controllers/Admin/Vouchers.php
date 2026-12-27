<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\VoucherModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Vouchers extends BaseController
{
    private const FILTERS = ['running', 'upcoming', 'expired', 'inactive'];

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $state   = (string) $this->request->getGet('state');
        $now     = date('Y-m-d H:i:s');

        $model = new VoucherModel();
        $model->select('vouchers.*, (SELECT COUNT(*) FROM ' . db_connect()->prefixTable('orders') . " o
                        WHERE o.voucherId = vouchers.id AND o.status <> 'cancelled') AS usedCount", false);

        if ($keyword !== '') {
            $model->groupStart()->like('code', $keyword)->orLike('description', $keyword)->groupEnd();
        }
        if (in_array($state, self::FILTERS, true)) {
            if ($state === 'inactive') {
                $model->where('status', 'inactive');
            } else {
                $model->where('status', 'active');
                if ($state === 'running') {
                    $model->where('startDate <=', $now)->where('endDate >=', $now);
                } elseif ($state === 'upcoming') {
                    $model->where('startDate >', $now);
                } else {
                    $model->where('endDate <', $now);
                }
            }
        }

        return view('admin/vouchers/index', [
            'vouchers' => $model->orderBy('id', 'DESC')->paginate(10),
            'pager'    => $model->pager,
            'keyword'  => $keyword,
            'state'    => $state,
            'now'      => $now,
        ]);
    }

    public function create()
    {
        return view('admin/vouchers/form', ['voucher' => null]);
    }

    public function edit(int $id)
    {
        return view('admin/vouchers/form', ['voucher' => $this->find($id)]);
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

    public function delete(int $id)
    {
        $this->find($id);
        // Voucher đã gắn với đơn hàng thì giữ lại để không mất lịch sử
        if (db_connect()->table('orders')->where('voucherId', $id)->countAllResults() > 0) {
            return redirect()->to('admin/vouchers')
                ->with('errors', ['Voucher đã được dùng trong đơn hàng. Hãy chuyển sang "Tạm tắt" thay vì xóa.']);
        }
        (new VoucherModel())->delete($id);

        return redirect()->to('admin/vouchers')->with('success', 'Đã xóa voucher.');
    }

    private function save(?int $id)
    {
        $data = [
            'code'           => strtoupper(trim((string) $this->request->getPost('code'))),
            'description'    => trim((string) $this->request->getPost('description')),
            'discountValue'  => (string) $this->request->getPost('discountValue'),
            'minOrderAmount' => (string) $this->request->getPost('minOrderAmount'),
            'startDate'      => $this->dateTime('startDate'),
            'endDate'        => $this->dateTime('endDate'),
            'status'         => $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active',
        ];

        $errors = [];
        if (! preg_match('/^[A-Z0-9_-]{1,20}$/', $data['code'])) {
            $errors[] = 'Mã chỉ gồm chữ không dấu, số, "-" hoặc "_", tối đa 20 ký tự.';
        }
        if ($data['startDate'] === '' || $data['endDate'] === '' || $data['endDate'] <= $data['startDate']) {
            $errors[] = 'Ngày kết thúc phải sau ngày bắt đầu.';
        }
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $model = new VoucherModel();
        // 'id' dùng cho placeholder {id} trong rule is_unique
        $ok = $id === null ? $model->insert($data) : $model->update($id, $data + ['id' => $id]);
        if (! $ok) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('admin/vouchers')->with('success', 'Đã lưu voucher.');
    }

    /** Đổi giá trị của input datetime-local sang định dạng DATETIME */
    private function dateTime(string $key): string
    {
        $date = \DateTime::createFromFormat('!Y-m-d\TH:i', (string) $this->request->getPost($key));

        return $date ? $date->format('Y-m-d H:i:s') : '';
    }

    private function find(int $id): array
    {
        return (new VoucherModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
