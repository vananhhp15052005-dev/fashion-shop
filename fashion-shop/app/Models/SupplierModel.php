<?php

namespace App\Models;

class SupplierModel extends AppModel
{
    protected $table = 'suppliers';
    protected $allowedFields = ['name', 'phone', 'email', 'address', 'status'];
    protected $validationRules = [
        'name'    => 'required|max_length[100]',
        'phone'   => 'required|max_length[20]',
        'email'   => 'required|valid_email|max_length[100]',
        'address' => 'required|max_length[255]',
    ];
}