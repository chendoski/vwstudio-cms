<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogPostModel;
use App\Models\BlogCategoryModel;

class Blog extends BaseController
{
    protected BlogPostModel $posts;
    protected BlogCategoryModel $cats;
    protected string $tblStreams = 'default_data_streams';
    protected string $tblFields  = 'default_data_fields';
    protected string $tblAssign  = 'default_data_field_assignments';

    protected $db;

    public function __construct()
    {

        $this->db = db_connect();

        $this->posts = new BlogPostModel();
        $this->cats  = new BlogCategoryModel();
    }

    // -------------------------
    // Posts
    // -------------------------
    public function posts()
    {
        $status   = (string)($this->request->getGet('status') ?? '');
        $category = (int)($this->request->getGet('category') ?? 0);
        $q        = trim((string)($this->request->getGet('q') ?? ''));

        $categories = $this->getCategoriesForSelect();
        $rows = $this->queryPosts($status, $category, $q);

        return view('admin/blog/posts', [
            'active' => 'blog-posts',
            'heading' => 'Blog Posts',
            'status' => $status,
            'category' => $category,
            'q' => $q,
            'categories' => $categories,
            'rows' => $rows,
        ]);
    }
    public function delete(int $id)
    {
        $post = $this->posts->find($id);
        if (! $post) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Post not found']);
        }

        $db = db_connect();
        $db->transStart();

        // delete post
        $this->posts->delete($id);

        // delete meta if exists
        if ($db->tableExists('default_blog_meta')) {
            $db->table('default_blog_meta')->where('blog_id', $id)->delete();
        }

        $db->transComplete();

        // return refreshed list HTML
        $filters = $this->request->getGet(); // reuse current filters
        $html = $this->postsList();

        return $this->response->setJSON([
            'ok' => true,
            'html' => $html
        ]);
    }

    public function postsList()
    {
        $status   = (string)($this->request->getGet('status') ?? '');
        $category = (int)($this->request->getGet('category') ?? 0);
        $q        = trim((string)($this->request->getGet('q') ?? ''));

        $rows = $this->queryPosts($status, $category, $q);

        return $this->response->setJSON([
            'ok' => true,
            'html' => view('admin/blog/_posts_table', ['rows' => $rows]),
        ]);
    }

    protected function queryPosts(string $status, int $category, string $q): array
    {
        $db = db_connect();
        $b = $db->table('default_blog p')
            ->select('p.*, c.title as category_title')
            ->join('default_blog_categories c', 'c.id = p.category_id', 'left');

        if ($status === 'draft' || $status === 'live') {
            $b->where('p.status', $status);
        }

        if ($category > 0) {
            $b->where('p.category_id', $category);
        }

        if ($q !== '') {
            $b->groupStart()
                ->like('p.title', $q)
                ->orLike('p.slug', $q)
                ->orLike('p.intro', $q)
                ->orLike('p.body', $q)
                ->orLike('p.keywords', $q)
                ->groupEnd();
        }

        // Prefer updated/created datetime if present, else unix fields
        $b->orderBy('COALESCE(p.updated, p.created) DESC', '', false)
            ->limit(250);

        return $b->get()->getResultArray();
    }

    // -------------------------
    // Create/Edit Form
    // -------------------------
    public function form(?int $id = null)
    {
        $post = null;
        if ($id) {
            $post = $this->posts->find($id);
            $heading = 'Edit Blog Post';
            if (! $post) return redirect()->to('/admin/content/blog/posts');
        } else {
            $heading = 'Create Blog Post';
        }

        $categories = $this->getCategoriesForSelect();

        // meta JSON (custom fields)
        $meta = $this->getMeta($id ?: 0);

        // assigned streams fields (definitions)
        $assigned = $this->getAssignedBlogFields();

        return view('admin/blog/form', [
            'active' => 'blog-posts',
            'heading' => $heading,
            'post' => $post,
            'categories' => $categories,
            'meta' => $meta,
            'assignedFields' => $assigned,
        ]);
    }

    public function create()
    {
        $now = date('Y-m-d H:i:s');
        $nowTs = time();

        $title = trim((string)$this->request->getPost('title'));
        $slug  = trim((string)$this->request->getPost('slug'));
        $status = (string)($this->request->getPost('status') ?? 'draft');
        $body = (string)($this->request->getPost('body') ?? '');
        $intro = (string)($this->request->getPost('intro') ?? '');
        $categoryId = (int)($this->request->getPost('category_id') ?? 0);
        $tags = trim((string)($this->request->getPost('tags') ?? ''));

        $published = (string)($this->request->getPost('published_at') ?? '');
        $createdDate = $published ? date('Y-m-d H:i:s', strtotime($published)) : $now;

        $data = [
            'created' => $createdDate,
            'updated' => $now,
            'created_on' => $published ? (int)strtotime($published) : $nowTs,
            'updated_on' => $nowTs,

            'title' => $title,
            'slug' => $slug,
            'status' => ($status === 'live') ? 'live' : 'draft',

            'intro' => $intro,
            'body' => $body,
            'parsed' => $body, // legacy field; keep in sync for now
            'type' => 'wysiwyg-simple',

            'category_id' => max(1, $categoryId), // legacy schema requires NOT NULL
            'keywords' => $tags,
            'comments_enabled' => '3 months',
            'preview_hash' => '',
            'author_id' => 0,
            'created_by' => null,
        ];

        $id = $this->posts->insert($data, true);

        // Save custom fields (meta JSON)
        $cf = $this->request->getPost('cf') ?? [];
        $cf = is_array($cf) ? $cf : [];
        $cf['meta_title'] = trim((string)($this->request->getPost('meta_title') ?? ''));
        $cf['meta_description'] = trim((string)($this->request->getPost('meta_description') ?? ''));
// Fallback meta title to post title if empty
        if (trim((string)($cf['meta_title'] ?? '')) === '') {
            $cf['meta_title'] = $title;
        }

        $this->saveMeta($id, $cf);

// Save ONLY meta to default_blog_meta.data
        $this->saveMeta($id, $cf);


        return redirect()->to('/admin/content/blog/edit/' . $id);
    }

    public function update(int $id)
    {
        $post = $this->posts->find($id);
        if (! $post) return $this->response->setStatusCode(404);

        $now = date('Y-m-d H:i:s');
        $nowTs = time();

        $title = trim((string)$this->request->getPost('title'));
        $slug  = trim((string)$this->request->getPost('slug'));
        $status = (string)($this->request->getPost('status') ?? 'draft');
        $body = (string)($this->request->getPost('body') ?? '');
        $intro = (string)($this->request->getPost('intro') ?? '');
        $categoryId = (int)($this->request->getPost('category_id') ?? 0);
        $tags = trim((string)($this->request->getPost('tags') ?? ''));

        $published = (string)($this->request->getPost('published_at') ?? '');
        $publishedTs = $published ? (int)strtotime($published) : (int)($post['created_on'] ?? $nowTs);

        $updates = [
            'updated' => $now,
            'updated_on' => $nowTs,

            'title' => $title,
            'slug' => $slug,
            'status' => ($status === 'live') ? 'live' : 'draft',

            'intro' => $intro,
            'body' => $body,
            'parsed' => $body,
            'type' => 'wysiwyg-simple',

            'category_id' => max(1, $categoryId),
            'keywords' => $tags,

            // keep created/created_on if user changed publish date
            'created' => date('Y-m-d H:i:s', $publishedTs),
            'created_on' => $publishedTs,
        ];

        $this->posts->update($id, $updates);

        // Save custom fields (meta JSON)
        $cf = $this->request->getPost('cf') ?? [];
        $cf = is_array($cf) ? $cf : [];
        $cf['meta_title'] = trim((string)($this->request->getPost('meta_title') ?? ''));
        $cf['meta_description'] = trim((string)($this->request->getPost('meta_description') ?? ''));
// Fallback meta title to post title if empty
        if (trim((string)($cf['meta_title'] ?? '')) === '') {
            $cf['meta_title'] = $title;
        }
        //log_message('error', 'CF KEYS: ' . json_encode(array_keys((array) $cf)));
        //log_message('error', 'CF POST: ' . json_encode($this->request->getPost('cf')));
        $this->saveMeta($id, $cf);


        return redirect()->to('/admin/content/blog/edit/' . $id);
    }

    // -------------------------
    // Categories
    // -------------------------
    public function categories()
    {
        $rows = $this->cats->orderBy('ordering_count IS NULL, ordering_count ASC', '', false)
            ->orderBy('title', 'ASC')
            ->findAll();

        return view('admin/blog/categories', ['active' => 'blog-posts','rows' => $rows, 'heading' => 'Blog Categories',]);
    }

    public function categoryCreate()
    {
        $title = trim((string)$this->request->getPost('title'));
        $slug  = trim((string)$this->request->getPost('slug'));

        if ($title === '' || $slug === '') {
            return $this->response->setJSON(['ok' => false, 'error' => 'Title and slug are required']);
        }

        $this->cats->insert([
            'title' => $title,
            'slug' => $slug,
            'ordering_count' => null,
        ]);

        return $this->response->setJSON(['ok' => true, 'html' => $this->renderCategoriesTable()]);
    }

    public function categoryUpdate(int $id)
    {
        $row = $this->cats->find($id);
        if (! $row) return $this->response->setJSON(['ok' => false, 'error' => 'Not found'])->setStatusCode(404);

        $title = trim((string)$this->request->getPost('title'));
        $slug  = trim((string)$this->request->getPost('slug'));

        if ($title === '' || $slug === '') {
            return $this->response->setJSON(['ok' => false, 'error' => 'Title and slug are required']);
        }

        $this->cats->update($id, ['title' => $title, 'slug' => $slug]);

        return $this->response->setJSON(['ok' => true, 'html' => $this->renderCategoriesTable()]);
    }

    public function categoryDelete(int $id)
    {
        $this->cats->delete($id);
        return $this->response->setJSON(['ok' => true, 'html' => $this->renderCategoriesTable()]);
    }

    public function categoryReorder()
    {
        $ids = $this->request->getPost('ids');
        if (!is_array($ids) || empty($ids)) {
            return $this->response->setJSON(['ok' => false, 'error' => 'No ids']);
        }

        $i = 1;
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id > 0) $this->cats->update($id, ['ordering_count' => $i++]);
        }

        return $this->response->setJSON(['ok' => true, 'html' => $this->renderCategoriesTable()]);
    }

    protected function renderCategoriesTable(): string
    {
        $rows = $this->cats->orderBy('ordering_count IS NULL, ordering_count ASC', '', false)
            ->orderBy('title', 'ASC')
            ->findAll();

        return view('admin/blog/_categories_table', ['active' => 'blog-posts','rows' => $rows,'heading' => 'Blog Categories',]);
    }

    // -------------------------
    // Custom Fields (Streams definitions + meta JSON storage)
    // -------------------------
    public function customFields()
    {
        $assigned = $this->getAssignedBlogFields();
        $allFields = $this->getAllStreamsFields();

        return view('admin/blog/custom_fields', [
            'active' => 'blog-posts',
            'heading' => 'Blog Custom fields',
            'assigned' => $assigned,
            'allFields' => $allFields,
        ]);
    }
    protected array $tblCacheCols = [];

    /**
     * Return array of column names for a table
     */
    protected function tableCols(string $table): array
    {
        if (isset($this->tblCacheCols[$table])) return $this->tblCacheCols[$table];

        $db = db_connect();
        $rows = $db->query("SHOW COLUMNS FROM `{$table}`")->getResultArray();
        $cols = array_map(fn($r) => $r['Field'] ?? '', $rows);

        return $this->tblCacheCols[$table] = $cols;
    }

    /**
     * Pick the first matching column from a preferred list.
     * If none match, optionally match by "contains" fragments.
     */
    protected function pickCol(array $cols, array $preferred, array $contains = []): ?string
    {
        foreach ($preferred as $c) {
            if (in_array($c, $cols, true)) return $c;
        }
        if ($contains) {
            foreach ($cols as $c) {
                $lc = strtolower($c);
                $ok = true;
                foreach ($contains as $frag) {
                    if (!str_contains($lc, strtolower($frag))) { $ok = false; break; }
                }
                if ($ok) return $c;
            }
        }
        return null;
    }

    /**
     * Find a likely auto-increment PK column (fallback).
     */
    protected function pickAutoIncrementPk(string $table): ?string
    {
        $db = db_connect();
        $rows = $db->query("SHOW COLUMNS FROM `{$table}`")->getResultArray();
        foreach ($rows as $r) {
            $extra = strtolower((string)($r['Extra'] ?? ''));
            if (str_contains($extra, 'auto_increment')) return (string)$r['Field'];
        }
        return null;
    }

    /**
     * Resolve streams schema column mapping for legacy Pyro/Streams-ish tables.
     */
    protected function streamsMap(): array
    {
        $streamsCols = $this->tableCols($this->tblStreams);
        $fieldsCols  = $this->tableCols($this->tblFields);
        $assignCols  = $this->tableCols($this->tblAssign);

        // Streams table
        $streamPk   = $this->pickCol($streamsCols, ['id', 'stream_id']) ?? $this->pickAutoIncrementPk($this->tblStreams) ?? 'id';
        $streamSlug = $this->pickCol($streamsCols,
            ['slug','handle','stream_slug','stream_handle','key','code'],
            ['slug']
        );
        $streamNs   = $this->pickCol($streamsCols, ['namespace','stream_namespace'], ['namespace']);
        $streamName = $this->pickCol($streamsCols, ['name','title','stream_name','stream_title'], ['name']);

        // Fields table
        $fieldPk   = $this->pickCol($fieldsCols, ['id','field_id']) ?? $this->pickAutoIncrementPk($this->tblFields) ?? 'id';
        $fieldName = $this->pickCol($fieldsCols, ['name','field_name','title','field_title'], ['name']);
        $fieldSlug = $this->pickCol($fieldsCols, ['slug','field_slug','handle','field_handle'], ['slug']);
        $fieldType = $this->pickCol($fieldsCols, ['type','field_type'], ['type']);
        $fieldNs   = $this->pickCol($fieldsCols, ['namespace','field_namespace'], ['namespace']);
        $fieldCfg  = $this->pickCol($fieldsCols, ['config','field_config'], ['config']);

        // Assignments table
        $assignPk   = $this->pickCol($assignCols, ['id','assignment_id']) ?? $this->pickAutoIncrementPk($this->tblAssign) ?? 'id';
        $assignSort = $this->pickCol($assignCols, ['sort_order','ordering','order','sort'], ['sort'])
            ?? $this->pickCol($assignCols, ['ordering_count'], ['order'])
            ?? null;

        $assignStreamId = $this->pickCol($assignCols, ['stream_id','data_stream_id'], ['stream','id']);
        $assignFieldId  = $this->pickCol($assignCols, ['field_id','data_field_id'], ['field','id']);
        $assignReq      = $this->pickCol($assignCols, ['required','is_required'], ['require']);
        $assignUniq     = $this->pickCol($assignCols, ['unique','is_unique'], ['unique']);
        $assignCfg      = $this->pickCol($assignCols, ['config','assignment_config'], ['config']);

        return [
            'streams' => [
                'pk' => $streamPk, 'slug' => $streamSlug, 'ns' => $streamNs, 'name' => $streamName,
            ],
            'fields' => [
                'pk' => $fieldPk, 'name' => $fieldName, 'slug' => $fieldSlug, 'type' => $fieldType,
                'ns' => $fieldNs, 'config' => $fieldCfg,
            ],
            'assign' => [
                'pk' => $assignPk, 'sort' => $assignSort, 'stream_id' => $assignStreamId, 'field_id' => $assignFieldId,
                'required' => $assignReq, 'unique' => $assignUniq, 'config' => $assignCfg,
            ],
        ];
    }


    protected function ensureBlogStreamId(): int
    {
        $db = db_connect();

        // Read column definitions so we can adapt to legacy schemas.
        $colRows = $db->query("SHOW COLUMNS FROM `{$this->tblStreams}`")->getResultArray();
        $cols = array_map(fn($r) => $r['Field'] ?? '', $colRows);

        $find = function(array $candidates) use ($cols) {
            foreach ($candidates as $c) {
                if (in_array($c, $cols, true)) return $c;
            }
            return null;
        };

        // 1) Primary key column (usually `id`, sometimes `stream_id`)
        $pk = $find(['id', 'stream_id']);
        if (!$pk) {
            // try to guess the auto_increment column
            foreach ($colRows as $r) {
                if (!empty($r['Extra']) && str_contains(strtolower($r['Extra']), 'auto_increment')) {
                    $pk = $r['Field'];
                    break;
                }
            }
        }
        if (!$pk) {
            throw new \RuntimeException("Can't determine primary key for {$this->tblStreams}. Columns: " . implode(', ', $cols));
        }

        // 2) Slug/identifier column (slug variants)
        $slugCol = $find([
            'slug', 'handle', 'key', 'code', 'stream', 'identifier',
            'stream_slug', 'stream_handle', 'stream_key', 'stream_code'
        ]);

        // If still not found, try any column containing "slug" or "handle"
        if (!$slugCol) {
            foreach ($cols as $c) {
                $lc = strtolower($c);
                if (str_contains($lc, 'slug') || str_contains($lc, 'handle')) {
                    $slugCol = $c;
                    break;
                }
            }
        }

        // 3) Namespace column (namespace variants)
        $nsCol = $find(['namespace', 'stream_namespace']);
        if (!$nsCol) {
            foreach ($cols as $c) {
                $lc = strtolower($c);
                if (str_contains($lc, 'namespace')) {
                    $nsCol = $c;
                    break;
                }
            }
        }

        // 4) Name column (name/title variants) used only on insert
        $nameCol = $find(['name', 'title', 'stream_name', 'stream_title']);
        $descCol = $find(['description', 'stream_description', 'desc']);

        if (!$slugCol) {
            throw new \RuntimeException("{$this->tblStreams} has no slug/handle-like column. Columns: " . implode(', ', $cols));
        }

        // Find existing blog stream
        $b = $db->table($this->tblStreams)->select($pk . ' as id');
        $b->where($slugCol, 'blog');
        if ($nsCol) $b->where($nsCol, 'blog');

        $row = $b->get()->getRowArray();
        if ($row) return (int)$row['id'];

        // Insert new blog stream (only set columns that exist)
        $insert = [];
        if ($nameCol) $insert[$nameCol] = 'Blog';
        $insert[$slugCol] = 'blog';
        if ($nsCol) $insert[$nsCol] = 'blog';
        if ($descCol) $insert[$descCol] = 'Blog custom fields';

        $db->table($this->tblStreams)->insert($insert);

        return (int)$db->insertID();
    }

    protected function getAssignedBlogFields(): array
    {
        $db = db_connect();
        $map = $this->streamsMap();
        $streamId = $this->ensureBlogStreamId();

        $aPk   = $map['assign']['pk'];
        $aSort = $map['assign']['sort'];
        $aSid  = $map['assign']['stream_id'] ?? 'stream_id';
        $aFid  = $map['assign']['field_id']  ?? 'field_id';

        $fPk   = $map['fields']['pk'];
        $fName = $map['fields']['name'];
        $fSlug = $map['fields']['slug'];
        $fType = $map['fields']['type'];
        $fNs   = $map['fields']['ns'];

        // Build select list with aliases (and safe fallbacks)
        $select = [];
        $select[] = "a.`{$aPk}` as assignment_id";
        if ($aSort) $select[] = "a.`{$aSort}` as sort_order";
        else        $select[] = "0 as sort_order";

        $select[] = "f.`{$fPk}` as field_id";
        $select[] = $fName ? "f.`{$fName}` as name" : "'' as name";
        $select[] = $fSlug ? "f.`{$fSlug}` as slug" : "'' as slug";
        $select[] = $fType ? "f.`{$fType}` as type" : "'' as type";
        $select[] = $fNs   ? "f.`{$fNs}` as namespace" : "'' as namespace";

        $qb = $db->table($this->tblAssign . ' a')
            ->select(implode(', ', $select), false)
            ->join($this->tblFields . ' f', "f.`{$fPk}` = a.`{$aFid}`", 'inner')
            ->where("a.`{$aSid}`", $streamId);

        if ($aSort) $qb->orderBy("a.`{$aSort}`", 'ASC');

        return $qb->get()->getResultArray();
    }


    protected function getAllStreamsFields(): array
    {
        $db = db_connect();
        $map = $this->streamsMap();

        $fPk   = $map['fields']['pk'];
        $fName = $map['fields']['name'];
        $fSlug = $map['fields']['slug'];
        $fType = $map['fields']['type'];
        $fNs   = $map['fields']['ns'];

        $select = [];
        $select[] = "`{$fPk}` as id";
        $select[] = $fName ? "`{$fName}` as name" : "'' as name";
        $select[] = $fSlug ? "`{$fSlug}` as slug" : "'' as slug";
        $select[] = $fType ? "`{$fType}` as type" : "'' as type";
        $select[] = $fNs   ? "`{$fNs}` as namespace" : "'' as namespace";

        return $db->table($this->tblFields)
            ->select(implode(', ', $select), false)
            ->orderBy($fNs ?: $fPk, 'ASC')
            ->orderBy($fName ?: $fPk, 'ASC')
            ->get()->getResultArray();
    }


    public function customFieldCreate()
    {
        $name = trim((string)$this->request->getPost('name'));
        $slug = trim((string)$this->request->getPost('slug'));
        $type = trim((string)$this->request->getPost('type'));

        if ($name === '' || $slug === '' || $type === '') {
            return $this->response->setJSON(['ok' => false, 'error' => 'Name, slug, and type are required']);
        }

        $db = db_connect();
        $map = $this->streamsMap();
        $streamId = $this->ensureBlogStreamId();

        $fName = $map['fields']['name'];
        $fSlug = $map['fields']['slug'];
        $fType = $map['fields']['type'];
        $fNs   = $map['fields']['ns'];
        $fCfg  = $map['fields']['config'];

        $aSid  = $map['assign']['stream_id'] ?? 'stream_id';
        $aFid  = $map['assign']['field_id']  ?? 'field_id';
        $aReq  = $map['assign']['required'];
        $aUniq = $map['assign']['unique'];
        $aSort = $map['assign']['sort'];
        $aCfg  = $map['assign']['config'];

        $db->transStart();

        // Insert field (only columns that exist)
        $fieldInsert = [];
        if ($fName) $fieldInsert[$fName] = $name;
        if ($fSlug) $fieldInsert[$fSlug] = $slug;
        if ($fType) $fieldInsert[$fType] = $type;
        if ($fNs)   $fieldInsert[$fNs]   = 'blog';
        if ($fCfg)  $fieldInsert[$fCfg]  = '{}';

        $db->table($this->tblFields)->insert($fieldInsert);
        $fieldId = (int)$db->insertID();

        // Insert assignment
        $assignInsert = [
            $aSid => $streamId,
            $aFid => $fieldId,
        ];
        if ($aReq)  $assignInsert[$aReq]  = 0;
        if ($aUniq) $assignInsert[$aUniq] = 0;
        if ($aSort) $assignInsert[$aSort] = 999;
        if ($aCfg)  $assignInsert[$aCfg]  = '{}';

        $db->table($this->tblAssign)->insert($assignInsert);

        $db->transComplete();

        return $this->response->setJSON(['ok' => true]);
    }


    public function customFieldAssign()
    {
        $fieldId = (int)($this->request->getPost('field_id') ?? 0);
        if ($fieldId <= 0) return $this->response->setJSON(['ok' => false, 'error' => 'Invalid field']);

        $streamId = $this->ensureBlogStreamId();
        $db = db_connect();

        $exists = $db->table($this->tblAssign)
            ->where('stream_id', $streamId)
            ->where('field_id', $fieldId)
            ->countAllResults();

        if (!$exists) {
            $db->table($this->tblAssign)->insert([
                'stream_id' => $streamId,
                'field_id' => $fieldId,
                'required' => 0,
                'unique' => 0,
                'sort_order' => 999,
                'config' => '{}',
            ]);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    public function customFieldUnassign(int $assignmentId)
    {
        $db = db_connect();
        $db->table($this->tblAssign)->where('id', $assignmentId)->delete();
        return $this->response->setJSON(['ok' => true]);
    }


    // -------------------------
    // Meta JSON storage
    // -------------------------
    protected function getMeta(int $postId): array
    {
        if ($postId <= 0) return [];

        $db = db_connect();
        $row = $db->table('default_blog_meta')->where('blog_id', $postId)->get()->getRowArray();
        if (! $row) return [];

        $data = json_decode((string)($row['data'] ?? ''), true);
        return is_array($data) ? $data : [];
    }

    protected function saveMeta(int $blogId, array $meta): void
    {
        $payload = is_array($meta) ? $meta : [];

        $db = $this->db ?? db_connect();

        $table = $db->table('default_blog_meta');

        $existing = $table
            ->where('blog_id', $blogId)
            ->get()
            ->getRowArray();

        $row = [
            'blog_id' => $blogId,
            'data'    => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'updated' => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $db->table('default_blog_meta')
                ->where('blog_id', $blogId)
                ->update($row);
        } else {
            $db->table('default_blog_meta')->insert($row);
        }
    }



    // -------------------------
    // Helpers
    // -------------------------
    protected function getCategoriesForSelect(): array
    {
        return $this->cats
            ->orderBy('ordering_count IS NULL, ordering_count ASC', '', false)
            ->orderBy('title', 'ASC')
            ->findAll();
    }
}
