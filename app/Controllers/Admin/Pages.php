<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Modules\Pages\Models\PageModel;
use App\Modules\Pages\Models\PageTypeModel;
use App\Modules\Pages\Services\LegacyEntryRepository;


class Pages extends BaseController
{
    protected PageModel $pages;
    protected PageTypeModel $types;

    public function __construct()
    {
        $this->pages = new PageModel();
        $this->types = new PageTypeModel();
        helper(['form']);
    }

    public function index()
    {
        $all = $this->pages->ordered()->findAll();

        $tree = $this->buildTree($all);

        return view('admin/pages/index', [
            'title'   => 'Pages',
            'heading' => 'Pages',
            'active'  => 'pages',
            'tree'    => $tree,
            'types'   => $this->types->orderBy('title','ASC')->findAll(),
        ]);
    }

    public function new()
    {
        $typeId   = (int)($this->request->getGet('type_id') ?? 0);
        $parentId = (int)($this->request->getGet('parent_id') ?? 0);

        $types = $this->types->orderBy('title','ASC')->findAll();
        if ($typeId === 0 && count($types) === 1) {
            $typeId = (int)$types[0]['id'];
        }

        if ($typeId === 0) {
            return redirect()->to(site_url('admin/content/pages'))
                ->with('error', 'Please choose a Page Type first.');
        }

        $type = $this->types->find($typeId);
        if (! $type) {
            return redirect()->to(site_url('admin/content/pages'))->with('error', 'Invalid Page Type.');
        }

        $entryForm = '';
        if (! empty($type['stream_id'])) {
            $entryForm = (new LegacyEntryRepository((int)$type['stream_id']))->buildAdminForm();
        }

        return view('admin/pages/form', [
            'title'     => 'New Page',
            'heading'   => 'New Page',
            'active'    => 'pages',
            'page'      => null,
            'type'      => $type,
            'types'     => $types,
            'parents'   => $this->pages->ordered()->findAll(),
            'parent_id' => $parentId,
            'entry'     => null,
            'entryForm' => $entryForm,
        ]);
    }

    public function create()
    {
        $typeId = (int)$this->request->getPost('type_id');
        $type   = $this->types->find($typeId);
        if (! $type) {
            return redirect()->back()->withInput()->with('error', 'Invalid Page Type.');
        }

        $entryId = null;
        if (! empty($type['stream_id'])) {
            $repo = new LegacyEntryRepository((int)$type['stream_id']);
            $entryData = $repo->createFromRequest($this->request);
            $repo->builder()->insert($entryData);
            $entryId = (int)db_connect()->insertID();
        }


        $pageData = $this->pagePayloadFromRequest();
        $pageData['type_id']  = $typeId;
        $pageData['entry_id'] = $entryId ?: null;
        $pageData['created_on'] = time();
        $pageData['updated_on'] = time();

        $this->normalizeHome($pageData);

        $this->pages->insert($pageData);

        return redirect()->to(site_url('admin/content/pages'))->with('success', 'Page created.');
    }

    public function edit(int $id)
    {
        $page = $this->pages->find($id);
        if (! $page) {
            return redirect()->to(site_url('admin/content/pages'))->with('error', 'Page not found.');
        }

        $types = $this->types->orderBy('title','ASC')->findAll();
        $type  = $this->types->find((int)$page['type_id']);

        $entry = null;
        $entryForm = '';
        if ($type && ! empty($type['stream_id']) && ! empty($page['entry_id'])) {
            $repo = new LegacyEntryRepository((int)$type['stream_id']);
            $entry = $repo->entry((int)$page['entry_id']);
            $entryForm = $repo->buildAdminForm($entry ?: []);
        }

        return view('admin/pages/form', [
            'title'     => 'Edit Page',
            'heading'   => 'Edit Page',
            'active'    => 'pages',
            'page'      => $page,
            'type'      => $type,
            'types'     => $types,
            'parents'   => $this->pages->ordered()->findAll(),
            'parent_id' => (int)($page['parent_id'] ?? 0),
            'entry'     => $entry,
            'entryForm' => $entryForm,
        ]);
    }

    public function update(int $id)
    {
        $page = $this->pages->find($id);
        if (! $page) {
            return redirect()->to(site_url('admin/content/pages'))->with('error', 'Page not found.');
        }

        $typeId = (int)$this->request->getPost('type_id');
        $type   = $this->types->find($typeId);
        if (! $type) {
            return redirect()->back()->withInput()->with('error', 'Invalid Page Type.');
        }

        // If page type changed, keep entry_id if set; otherwise create.
        $entryId = (int)($page['entry_id'] ?? 0);
        if (! empty($type['stream_id'])) {
            $repo = new LegacyEntryRepository((int)$type['stream_id']);
            if ($entryId > 0) {
                $repo->builder()->where('id', $entryId)->update($repo->updateFromRequest($this->request));
            } else {
                $repo->builder()->insert($repo->createFromRequest($this->request));
                $entryId = (int)db_connect()->insertID();
            }
        }

        $pageData = $this->pagePayloadFromRequest();
        $pageData['type_id']    = $typeId;
        $pageData['entry_id']   = $entryId ?: null;
        $pageData['updated_on'] = time();

        $this->normalizeHome($pageData);

        $this->pages->update($id, $pageData);

        return redirect()->to(site_url('admin/content/pages'))->with('success', 'Page updated.');
    }

    public function delete(int $id)
    {
        $page = $this->pages->find($id);
        if (! $page) {
            return redirect()->to(site_url('admin/content/pages'))->with('error', 'Page not found.');
        }

        $this->deleteRecursive($id);

        return redirect()->to(site_url('admin/content/pages'))->with('success', 'Page deleted.');
    }

    public function duplicate(int $id)
    {
        // Basic duplicate: duplicates a page record only (does NOT duplicate stream entry or children).
        $page = $this->pages->find($id);
        if (! $page) {
            return redirect()->to(site_url('admin/content/pages'))->with('error', 'Page not found.');
        }

        unset($page['id']);
        $page['title'] = ($page['title'] ?? 'Untitled') . ' (Copy)';
        $page['slug']  = ($page['slug'] ?? 'page') . '-copy-' . time();
        $page['uri']   = $this->deriveUri($page['parent_id'] ?? 0, $page['slug'] ?? '');
        $page['is_home'] = 0;
        $page['created_on'] = time();
        $page['updated_on'] = time();

        $this->pages->insert($page);

        return redirect()->to(site_url('admin/content/pages'))->with('success', 'Page duplicated.');
    }

    // --------------------
    // Helpers
    // --------------------

    private function pagePayloadFromRequest(): array
    {
        $parentId = (int)$this->request->getPost('parent_id');
        $slug     = trim((string)$this->request->getPost('slug'));
        $uri      = trim((string)$this->request->getPost('uri'));

        if ($uri === '' && $slug !== '') {
            $uri = $this->deriveUri($parentId, $slug);
        }

        return [
            'title'       => trim((string)$this->request->getPost('title')),
            'slug'        => $slug,
            'uri'         => ltrim($uri, '/'),
            'parent_id'   => $parentId,
            'status'      => $this->request->getPost('status') === 'live' ? 'live' : 'draft',
            'strict_uri'  => $this->request->getPost('strict_uri') ? 1 : 0,
            'restricted_to' => $this->request->getPost('restricted_to') ?: null,

            'meta_title'        => $this->request->getPost('meta_title') ?: null,
            'meta_keywords'     => $this->request->getPost('meta_keywords') ?: null,
            'meta_description'  => $this->request->getPost('meta_description') ?: null,
            'meta_robots_no_index'  => $this->request->getPost('meta_robots_no_index') ? 1 : 0,
            'meta_robots_no_follow' => $this->request->getPost('meta_robots_no_follow') ? 1 : 0,

            'css' => $this->request->getPost('css') ?: null,
            'js'  => $this->request->getPost('js') ?: null,

            'rss_enabled'      => $this->request->getPost('rss_enabled') ? 1 : 0,
            'comments_enabled' => $this->request->getPost('comments_enabled') ? 1 : 0,

            'is_home' => $this->request->getPost('is_home') ? 1 : 0,
        ];
    }

    private function normalizeHome(array $pageData): void
    {
        if (! empty($pageData['is_home'])) {
            // Unset existing home
            $this->pages->where('is_home', 1)->set(['is_home' => 0])->update();
        }
    }

    private function deriveUri(int $parentId, string $slug): string
    {
        $slug = trim($slug, '/');
        if ($parentId <= 0) {
            return $slug;
        }
        $parent = $this->pages->find($parentId);
        $base = $parent['uri'] ?: ($parent['slug'] ?? '');
        $base = trim((string)$base, '/');
        return $base === '' ? $slug : ($base . '/' . $slug);
    }

    private function buildTree(array $pages): array
    {
        $byParent = [];
        foreach ($pages as $p) {
            $pid = (int)($p['parent_id'] ?? 0);
            $byParent[$pid][] = $p;
        }

        $walk = function(int $parentId) use (&$walk, &$byParent): array {
            $out = [];
            foreach ($byParent[$parentId] ?? [] as $p) {
                $p['_children'] = $walk((int)$p['id']);
                $out[] = $p;
            }
            return $out;
        };

        return $walk(0);
    }

    private function deleteRecursive(int $id): void
    {
        $children = $this->pages->where('parent_id', $id)->findAll();
        foreach ($children as $c) {
            $this->deleteRecursive((int)$c['id']);
        }

        // NOTE: we do NOT delete the related entry row here (stream table),
        // because types/streams can change and it can be risky without enforcing FK.
        $this->pages->delete($id);
    }
}
