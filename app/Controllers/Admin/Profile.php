<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use App\Models\UserModel;

class Profile extends Controller
{
    public function index()
    {
        helper('auth');
        $user = auth_user();
        if (! $user) return redirect()->to('/admin/login');

        return view('admin/profile/index', [
            'title' => 'Profile',
            'heading' => 'Profile',
            'active' => 'profile',
            'user' => $user,
        ]);
    }

    public function update()
    {
        helper('auth');
        $user = auth_user();
        if (! $user) return redirect()->to('/admin/login');

        $m = new UserModel();
        $data = [
            'email' => trim((string) $this->request->getPost('email')),
            'display_name' => trim((string) $this->request->getPost('display_name')),
        ];

        if (! $m->update((int) $user['id'], $data)) {
            return redirect()->back()->withInput()->with('error', implode("\n", $m->errors() ?: ['Could not update profile.']));
        }

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            if (strlen($password) < 8) {
                return redirect()->back()->withInput()->with('error', 'Password must be at least 8 characters.');
            }
            $m->setPassword((int) $user['id'], $password);
        }

        return redirect()->to('/admin/profile')->with('success', 'Profile updated.');
    }
}
