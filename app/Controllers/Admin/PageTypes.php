<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageTypeModel;
use App\Models\StreamModel;
use App\Services\StreamCreator;
use App\Services\ThemeLayoutService;

class PageTypes extends BaseController
{
    public function index()
    {
        $model = new PageTypeModel();

        return view('admin/page_types/index', [
            'types' => $model->getWithStream(),
        ]);
    }

    public function create()
    {
        return view('admin/page_types/form', [
            'streams' => (new StreamModel())->forNamespace('pages'),
            'layouts' => (new ThemeLayoutService())->getLayouts(),
            'type'    => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        // Auto-create stream if none selected
        if (empty($data['stream_id'])) {
            $streamId = (new StreamCreator())->createPageTypeStream(
                $data['slug'],
                $data['title']
            );

            $data['stream_id'] = $streamId;
        }

        (new PageTypeModel())->insert($data);

        return redirect()->to('/admin/content/page-types');
    }


    public function edit(int $id)
    {
        return view('admin/page_types/form', [
            'type'    => (new PageTypeModel())->find($id),
            'streams' => (new StreamModel())->forNamespace('pages'),
            'layouts' => (new ThemeLayoutService())->getLayouts(),
        ]);
    }

    public function update(int $id)
    {
        (new PageTypeModel())->update($id, $this->request->getPost());
        return redirect()->to('/admin/content/page-types');
    }
}
