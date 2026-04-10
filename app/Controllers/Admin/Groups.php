<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use App\Models\GroupModel;

class Groups extends Controller
{
    public function index()
    {
        $groups = (new GroupModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/groups/index', [
            'title' => 'Groups',
            'heading' => 'Groups',
            'active' => 'users',
            'groups' => $groups,
        ]);
    }

    public function new()
    {
        return view('admin/groups/new', [
            'title' => 'New Group',
            'heading' => 'New Group',
            'active' => 'users',
        ]);
    }

    public function create()
    {
        $m = new GroupModel();
        $data = [
                        'name' => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        if (! $m->insert($data)) {
            return redirect()->back()->withInput()->with('error', implode("\n", $m->errors() ?: ['Could not create group.']));
        }

        return redirect()->to('/admin/users/groups')->with('success', 'Group created.');
    }

    public function edit(int $id)
    {
        $m = new GroupModel();
        $group = $m->find($id);
        if (! $group) return redirect()->to('/admin/users/groups')->with('error', 'Group not found.');

        return view('admin/groups/edit', [
            'title' => 'Edit Group',
            'heading' => 'Edit Group',
            'active' => 'users',
            'group' => $group,
        ]);
    }

    public function update(int $id)
    {
        $m = new GroupModel();
        $group = $m->find($id);
        if (! $group) return redirect()->to('/admin/users/groups')->with('error', 'Group not found.');

        $data = [
                        'name' => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        if (! $m->update($id, $data)) {
            return redirect()->back()->withInput()->with('error', implode("\n", $m->errors() ?: ['Could not update group.']));
        }

        return redirect()->to('/admin/users/groups')->with('success', 'Group updated.');
    }
}
