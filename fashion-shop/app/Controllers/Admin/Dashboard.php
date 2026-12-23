<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();

        $data = [
            'totalUsers'    => (new UserModel())->where('role', 'user')->countAllResults(),
            'totalProducts' => (new ProductModel())->countAllResults(),
            'totalOrders'   => $orderModel->countAllResults(false),
            'pendingOrders' => $orderModel->where('status', 'pending')->countAllResults(),
            'revenue'       => (new OrderModel())
                                    ->selectSum('finalAmount')
                                    ->where('status', 'completed')
                                    ->first()['finalAmount'] ?? 0,
        ];

        return view('admin/dashboard', $data);
    }
}