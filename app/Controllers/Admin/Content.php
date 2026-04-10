<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Content extends Controller
{
    public function index()
    {
        return view('admin/content/index', [
            'title' => 'Content',
            'heading' => 'Content',
            'active' => 'content',
        ]);
    }
}
