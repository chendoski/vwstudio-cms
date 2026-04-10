<?php

namespace App\Controllers\Admin;

use App\Models\VariableModel;
use CodeIgniter\Controller;

class Variables extends Controller
{
    public function index()
    {
        $vars = (new VariableModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/variables/index', [
            'title' => 'Variables',
            'heading' => 'Variables',
            'active' => 'variables',
            'vars' => $vars,
        ]);
    }

    public function new()
    {
        return view('admin/variables/form', [
            'title' => 'New Variable',
            'heading' => 'New Variable',
            'active' => 'variables',
            'var' => ['name' => '', 'data' => ''],
            'action' => '/admin/settings/variables/create',
        ]);
    }

    public function create()
    {
        $variables = new VariableModel();
        $name = trim((string) $this->request->getPost('name'));
        $data = (string) $this->request->getPost('data');

        if ($name === '') {
            return redirect()->back()->withInput()->with('error', 'Name is required.');
        }

        // Keep names unique (legacy convention)
        $existing = $variables->where('name', $name)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'A variable with that name already exists.');
        }

        $variables->insert(['name' => $name, 'data' => $data]);
        return redirect()->to('/admin/settings/variables')->with('success', 'Variable created.');
    }

    public function edit(int $id)
    {
        $var = (new VariableModel())->find($id);
        if (!$var) {
            return redirect()->to('/admin/settings/variables')->with('error', 'Variable not found.');
        }

        return view('admin/variables/form', [
            'title' => 'Edit Variable',
            'heading' => 'Edit Variable',
            'active' => 'variables',
            'var' => $var,
            'action' => "/admin/settings/variables/{$id}/update",
        ]);
    }

    public function update(int $id)
    {
        $variables = new VariableModel();
        $var = $variables->find($id);
        if (!$var) {
            return redirect()->to('/admin/settings/variables')->with('error', 'Variable not found.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $data = (string) $this->request->getPost('data');

        if ($name === '') {
            return redirect()->back()->withInput()->with('error', 'Name is required.');
        }

        $existing = $variables->where('name', $name)->where('id !=', $id)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'A variable with that name already exists.');
        }

        $variables->update($id, ['name' => $name, 'data' => $data]);
        return redirect()->to('/admin/settings/variables')->with('success', 'Variable updated.');
    }

    public function delete(int $id)
    {
        (new VariableModel())->delete($id);
        return redirect()->to('/admin/settings/variables')->with('success', 'Variable deleted.');
    }
}
