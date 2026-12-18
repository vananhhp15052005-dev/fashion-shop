<?php

namespace App\Models;

use CodeIgniter\Model;

abstract class AppModel extends Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;   // schema dùng cột status, không có deletedAt
    protected $protectFields    = true;
    protected $useTimestamps    = false;   // bảng nào có createdAt thì bật riêng
    protected $dateFormat       = 'datetime';
}