<?php

namespace App\Models;

class ColorModel extends AppModel
{
    protected $table = 'colors';
    protected $allowedFields = ['name', 'colorCode'];
    protected $validationRules = [
        'name'      => 'required|max_length[255]',
        'colorCode' => 'required|max_length[20]',
    ];
}