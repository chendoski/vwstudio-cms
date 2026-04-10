<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Structure extends Controller
{
    public function index()
    {
        return view('admin/section', [
            'section' => 'Structure',
        ]);
    }
}
