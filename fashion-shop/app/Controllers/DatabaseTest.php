<?php

namespace App\Controllers;

use Config\Database;

class DatabaseTest extends BaseController
{
    public function index()
    {
        try {
            $db = Database::connect();
            $db->initialize();

            if ($db->connID) {
                echo 'Ket noi database thanh cong';
            } 
        } catch (\Exception $e) {
            echo 'Ket noi database that bai ' . $e->getMessage();
        }
    }
}