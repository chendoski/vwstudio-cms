<?php
namespace App\Modules\Navigation\Controllers\Admin;

use App\Controllers\BaseController;
use App\Modules\Navigation\Models\NavigationGroupModel;

class NavigationGroups extends BaseController
{
    public function index()
    {
        return view('admin/navigation/groups',[
            'groups'=>(new NavigationGroupModel())->findAll()
        ]);
    }

    public function create()
    {
        return view('admin/navigation/group_form');
    }

    public function store()
    {
        (new NavigationGroupModel())->insert([
            'title'=>$this->request->getPost('title'),
            'abbrev'=>$this->request->getPost('slug'),
        ]);

        return redirect()->to('/admin/structure/navigation');
    }
}
