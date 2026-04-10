<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\GroupModel;
use App\Models\UserGroupModel;

class Users extends Controller
{
    public function index()
    {
        $users = (new UserModel())->orderBy('id', 'DESC')->findAll();

        return view('admin/users/index', [
            'title' => 'Users',
            'heading' => 'Users',
            'active' => 'users',
            'users' => $users,
        ]);
    }

    public function new()
    {
        $groups = (new GroupModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/users/new', [
            'title' => 'New User',
            'heading' => 'New User',
            'active' => 'users',
            'groups' => $groups,
            'assigned' => [],
        ]);
    }

    public function create()
    {
        $m = new UserModel();

        $password = (string) $this->request->getPost('password');
        if (strlen($password) < 8) {
            return redirect()->back()->withInput()->with('error', 'Password must be at least 8 characters.');
        }

        $data = [
            'email' => trim((string) $this->request->getPost('email')),
            'username' => trim((string) $this->request->getPost('username')),
            'display_name' => trim((string) $this->request->getPost('display_name')),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => (int) ($this->request->getPost('is_active') ? 1 : 0),
        ];

        if (! $m->insert($data)) {
            return redirect()->back()->withInput()->with('error', implode("\n", $m->errors() ?: ['Could not create user.']));
        }

        $userId = (int) $m->getInsertID();

        $groupIds = (array) $this->request->getPost('groups');
        $ug = new UserGroupModel();
        foreach ($groupIds as $gid) {
            $gid = (int) $gid;
            if ($gid > 0) $ug->insert(['user_id' => $userId, 'group_id' => $gid]);
        }

        return redirect()->to('/admin/users')->with('success', 'User created.');
    }

    public function edit(int $id)
    {
        $m = new UserModel();
        $user = $m->find($id);
        if (! $user) return redirect()->to('/admin/users')->with('error', 'User not found.');

        $groups = (new GroupModel())->orderBy('name', 'ASC')->findAll();
        $assigned = array_map('intval', array_column((new UserGroupModel())->where('user_id', $id)->findAll(), 'group_id'));

        return view('admin/users/edit', [
            'title' => 'Edit User',
            'heading' => 'Edit User',
            'active' => 'users',
            'user' => $user,
            'groups' => $groups,
            'assigned' => $assigned,
        ]);
    }

    public function update(int $id)
    {
        $m = new UserModel();
        $user = $m->find($id);
        if (! $user) return redirect()->to('/admin/users')->with('error', 'User not found.');

        $data = [
            'email' => trim((string) $this->request->getPost('email')),
            'username' => trim((string) $this->request->getPost('username')),
            'display_name' => trim((string) $this->request->getPost('display_name')),
            'is_active' => (int) ($this->request->getPost('is_active') ? 1 : 0),
        ];

        if (! $m->update($id, $data)) {
            return redirect()->back()->withInput()->with('error', implode("\n", $m->errors() ?: ['Could not update user.']));
        }

        // groups
        $ug = new UserGroupModel();
        $ug->where('user_id', $id)->delete();
        $groupIds = (array) $this->request->getPost('groups');
        foreach ($groupIds as $gid) {
            $gid = (int) $gid;
            if ($gid > 0) $ug->insert(['user_id' => $id, 'group_id' => $gid]);
        }

        // optional password update
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            if (strlen($password) < 8) {
                return redirect()->back()->withInput()->with('error', 'Password must be at least 8 characters.');
            }
            $m->setPassword($id, $password);
        }

        return redirect()->to('/admin/users')->with('success', 'User updated.');
    }
}
