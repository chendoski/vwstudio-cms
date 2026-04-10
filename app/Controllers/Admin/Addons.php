<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Addons extends Controller
{
    public function index()
    {
        return view('admin/section', [
            'section' => 'Addons',
        ]);
    }
}
