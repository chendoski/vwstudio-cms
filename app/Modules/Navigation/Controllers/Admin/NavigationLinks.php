<?php

namespace App\Modules\Navigation\Controllers\Admin;

use App\Controllers\BaseController;
use App\Modules\Navigation\Models\NavigationGroupModel;
use App\Modules\Navigation\Models\NavigationLinkModel;
use App\Modules\Pages\Models\PageModel;

class NavigationLinks extends BaseController
{
    public function index(int $groupId)
    {
        $group = (new NavigationGroupModel())->find($groupId);
        if (! $group) {
            return redirect()->to('/admin/structure/navigation')
                ->with('error', 'Navigation group not found.');
        }

        $links = (new NavigationLinkModel())
            ->where('navigation_group_id', $groupId)
            ->orderBy('position', 'ASC')
            ->findAll();

        return view('admin/navigation/links/index', [
            'title'  => 'Navigation Links',
            'active' => 'navigation',
            'group'  => $group,
            'links'  => $links,
            'groupId'=> $groupId,
        ]);
    }

    public function create(int $groupId)
    {
        $group = (new NavigationGroupModel())->find($groupId);
        if (! $group) {
            return redirect()->to('/admin/structure/navigation')
                ->with('error', 'Navigation group not found.');
        }

        $parents = (new NavigationLinkModel())
            ->where('navigation_group_id', $groupId)
            ->orderBy('position', 'ASC')
            ->findAll();

        $pages = (new PageModel())->ordered()->findAll();

        return view('admin/navigation/links/form', [
            'title'   => 'Add Link',
            'active'  => 'navigation',
            'group'   => $group,
            'groupId' => $groupId,
            'link'    => null,
            'parents' => $parents,
            'pages'   => $pages,
        ]);
    }

    public function store(int $groupId)
    {
        $model = new NavigationLinkModel();

        $max = $model->where('navigation_group_id', $groupId)
            ->selectMax('position')
            ->first();

        $data = $this->payloadFromRequest($groupId);
        $data['position'] = (int)($max['position'] ?? 0) + 1;

        $model->insert($data);

        return redirect()
            ->to("/admin/structure/navigation/{$groupId}/links")
            ->with('success', 'Link created.');
    }

    public function edit(int $groupId, int $id)
    {
        $model = new NavigationLinkModel();
        $link  = $model->find($id);

        if (! $link || (int)$link['navigation_group_id'] !== $groupId) {
            return redirect()
                ->to("/admin/structure/navigation/{$groupId}/links")
                ->with('error', 'Link not found.');
        }

        $parents = $model
            ->where('navigation_group_id', $groupId)
            ->where('id !=', $id)
            ->orderBy('position', 'ASC')
            ->findAll();

        $pages = (new PageModel())->ordered()->findAll();

        return view('admin/navigation/links/form', [
            'title'   => 'Edit Link',
            'active'  => 'navigation',
            'groupId' => $groupId,
            'group'   => null,
            'link'    => $link,
            'parents' => $parents,
            'pages'   => $pages,
        ]);
    }

    public function update(int $groupId, int $id)
    {
        $model = new NavigationLinkModel();
        $link  = $model->find($id);

        if (! $link || (int)$link['navigation_group_id'] !== $groupId) {
            return redirect()
                ->to("/admin/structure/navigation/{$groupId}/links")
                ->with('error', 'Link not found.');
        }

        $model->update($id, $this->payloadFromRequest($groupId));

        return redirect()
            ->to("/admin/structure/navigation/{$groupId}/links")
            ->with('success', 'Link updated.');
    }

    public function delete(int $groupId, int $id)
    {
        $model = new NavigationLinkModel();
        $link  = $model->find($id);

        if ($link && (int)$link['navigation_group_id'] === $groupId) {
            $model->delete($id);
        }

        return redirect()
            ->to("/admin/structure/navigation/{$groupId}/links")
            ->with('success', 'Link deleted.');
    }

    public function reorder(int $groupId)
    {
        $payload = $this->request->getJSON(true);

        if (! isset($payload['items']) || ! is_array($payload['items'])) {
            return $this->response->setStatusCode(400)
                ->setJSON(['ok' => false]);
        }

        $model = new NavigationLinkModel();
        db_connect()->transStart();

        foreach ($payload['items'] as $row) {
            $model->update((int)$row['id'], [
                'parent'   => $row['parent'] ?: null,
                'position' => (int)$row['position'],
            ]);
        }

        db_connect()->transComplete();

        return $this->response->setJSON(['ok' => true]);
    }

    private function payloadFromRequest(int $groupId): array
    {
        $type = $this->request->getPost('link_type');

        $data = [
            'navigation_group_id' => $groupId,
            'title'       => trim((string)$this->request->getPost('title')),
            'parent'      => (int)$this->request->getPost('parent') ?: null,
            'link_type'   => $type,
            'page_id'     => $this->request->getPost('page_id') ?: null,
            'module_name' => trim((string)$this->request->getPost('module_name')),
            'url'         => trim((string)$this->request->getPost('url')),
            'uri'         => ltrim(trim((string)$this->request->getPost('uri')), '/'),
            'target'      => trim((string)$this->request->getPost('target')) ?: null,
            'class'       => trim((string)$this->request->getPost('class')) ?: '',
        ];

        // Normalize by type
        if ($type === 'page') {
            $data['url'] = $data['module_name'] = '';
        } elseif ($type === 'url') {
            $data['uri'] = $data['module_name'] = '';
            $data['page_id'] = null;
        } elseif ($type === 'module') {
            $data['url'] = '';
            $data['page_id'] = null;
        } else {
            $data['url'] = $data['module_name'] = '';
            $data['page_id'] = null;
        }

        return $data;
    }

    // Add to: app/Modules/Navigation/Controllers/Admin/NavigationLinks.php

    public function quickUpdate(int $groupId, int $id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Invalid request']);
        }

        $model = new NavigationLinkModel();
        $link  = $model->find($id);

        if (! $link || (int)$link['navigation_group_id'] !== $groupId) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'error' => 'Link not found']);
        }

        $payload = $this->request->getJSON(true) ?: [];

        // Only allow safe quick-edit fields
        $data = [
            'title'         => isset($payload['title']) ? trim((string)$payload['title']) : ($link['title'] ?? ''),
            'target'        => isset($payload['target']) ? (trim((string)$payload['target']) ?: null) : ($link['target'] ?? null),
            'class'         => isset($payload['class']) ? trim((string)$payload['class']) : ($link['class'] ?? ''),
            'restricted_to' => isset($payload['restricted_to']) ? (trim((string)$payload['restricted_to']) ?: null) : ($link['restricted_to'] ?? null),
        ];

        if ($data['title'] === '') {
            return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'error' => 'Title is required']);
        }

        $model->update($id, $data);

        return $this->response->setJSON(['ok' => true]);
    }

    public function deleteJson(int $groupId, int $id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Invalid request']);
        }

        $model = new NavigationLinkModel();
        $link  = $model->find($id);

        if (! $link || (int)$link['navigation_group_id'] !== $groupId) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'error' => 'Link not found']);
        }

        $model->delete($id);

        return $this->response->setJSON(['ok' => true]);
    }

}
