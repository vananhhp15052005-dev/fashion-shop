<?php

namespace App\Models;

class UserModel extends AppModel
{
    protected $table = 'users';

    protected $allowedFields = [
        'username', 'password', 'fullName', 'phone', 'address', 'role', 'status',
    ];

    // Bảng chỉ có createdAt, không có updatedAt
    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = '';

    // Cột address kiểu JSON: tự chuyển mảng PHP <-> chuỗi JSON (CI >= 4.4)
    protected array $casts = [
        'address' => '?json-array',
    ];

    protected $validationRules = [
        'username' => 'required|min_length[4]|max_length[100]|is_unique[users.username,id,{id}]',
        'password' => 'required|min_length[6]',
        'fullName' => 'required|max_length[255]',
        'phone'    => 'required|max_length[20]',
        'role'     => 'permit_empty|in_list[user,admin]',
        'status'   => 'permit_empty|in_list[active,inactive]',
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}