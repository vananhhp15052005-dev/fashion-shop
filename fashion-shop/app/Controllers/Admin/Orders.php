<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InventoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Orders extends BaseController
{
    public function index()
    {
        $config  = config('Orders');
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $from    = $this->date('from');
        $to      = $this->date('to');

        $model = new OrderModel();
        if ($keyword !== '') {
            $model->groupStart()
                ->like('customerName', $keyword)
                ->orLike('customerPhone', $keyword);
            if (ctype_digit(ltrim($keyword, '#'))) {
                $model->orWhere('id', (int) ltrim($keyword, '#'));
            }
            $model->groupEnd();
        }
        if (isset($config->statuses[$status])) {
            $model->where('status', $status);
        }
        if ($from !== '') {
            $model->where('createdAt >=', $from . ' 00:00:00');
        }
        if ($to !== '') {
            $model->where('createdAt <=', $to . ' 23:59:59');
        }

        $counts = array_column(
            db_connect()->table('orders')->select('status, COUNT(*) AS total')->groupBy('status')->get()->getResultArray(),
            'total',
            'status'
        );

        return view('admin/orders/index', [
            'orders'  => $model->orderBy('id', 'DESC')->paginate(15),
            'pager'   => $model->pager,
            'counts'  => $counts,
            'config'  => $config,
            'keyword' => $keyword,
            'status'  => $status,
            'from'    => $from,
            'to'      => $to,
        ]);
    }

    public function show(int $id)
    {
        return view('admin/orders/show', [
            'order'   => $this->find($id),
            'items'   => (new OrderItemModel())->where('orderId', $id)->findAll(),
            'payment' => (new PaymentModel())->where('orderId', $id)->first(),
            'config'  => config('Orders'),
        ]);
    }

    public function status(int $id)
    {
        $this->find($id);
        $config = config('Orders');
        $to     = (string) $this->request->getPost('status');
        $back   = redirect()->to("admin/orders/{$id}");
        $db     = db_connect();
        $db->transBegin();

        // Khóa đơn để bấm 2 lần không hoàn kho 2 lần
        $sql = 'SELECT status FROM ' . $db->prefixTable('orders') . ' WHERE id = ?';
        if ($db->DBDriver === 'MySQLi') {
            $sql .= ' FOR UPDATE';
        }
        $current = $db->query($sql, [$id])->getRowArray()['status'] ?? '';

        if (! in_array($to, $config->next[$current] ?? [], true)) {
            $db->transRollback();

            return $back->with('errors', ['Không thể chuyển sang trạng thái này. Đơn có thể vừa được cập nhật.']);
        }

        if ($to === 'cancelled') {
            $inventory = new InventoryModel();
            foreach ((new OrderItemModel())->where('orderId', $id)->findAll() as $item) {
                $inventory->increase((int) $item['variantId'], (int) $item['quantity']);
            }
        }

        $db->table('orders')->where('id', $id)->update(['status' => $to]);

        if (! $db->transStatus()) {
            $db->transRollback();

            return $back->with('errors', ['Lỗi cơ sở dữ liệu, chưa thay đổi gì.']);
        }
        $db->transCommit();

        return $back->with('success', 'Đã chuyển đơn sang "' . $config->statuses[$to][0] . '".');
    }

    private function date(string $key): string
    {
        $value = (string) $this->request->getGet($key);

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';
    }

    private function find(int $id): array
    {
        return (new OrderModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
