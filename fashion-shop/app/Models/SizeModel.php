<?php

namespace App\Models;

class SizeModel extends AppModel
{
    protected $table = 'sizes';
    protected $allowedFields = ['name', 'description'];
    protected $validationRules = ['name' => 'required|max_length[255]', 'description' => 'required'];
}