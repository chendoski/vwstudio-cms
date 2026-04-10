<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\Files\UploadedFile;
use App\Models\CmsFileFolderModel;
use App\Models\CmsFileModel;

class Files extends Controller
{
    protected CmsFileFolderModel $folders;
    protected CmsFileModel $files;

    public function __construct()
    {
        $this->folders = new CmsFileFolderModel();
        $this->files   = new CmsFileModel();
        helper(['text', 'filesystem', 'form', 'url']);
    }

    public function index()
    {
        $root = $this->folders->where('path', '')->first();
        $rootId = $root ? (int)$root['id'] : null;

        $activeFolderId = (int)($this->request->getGet('folder') ?? $rootId ?? 0);
        $activeFolder = $activeFolderId ? $this->folders->find($activeFolderId) : $root;

        $tree = $this->folders->buildTree($rootId ? $rootId : null);
        $fileRows = $this->files->inFolder($activeFolderId ?: null);

        return view('admin/files/index', [
            'title' => 'Files',
            'active' => 'files',
            'heading' => 'Files',
            'tree' => $tree,
            'activeFolder' => $activeFolder,
            'activeFolderId' => $activeFolderId,
            'files' => $fileRows,
        ]);
    }

    public function resolve()
    {
        $path = trim((string)($this->request->getGet('path') ?? ''), "/ \t\n\r\0\x0B");

        // Root
        if ($path === '') {
            $root = $this->folders->where('path', '')->first();
            return $this->response->setJSON([
                'ok' => true,
                'id' => $root ? (int)$root['id'] : 0,
            ]);
        }

        // Find by unique "path" column
        $folder = $this->folders->where('path', $path)->first();
        if (! $folder) {
            return $this->response->setJSON([
                'ok' => false,
                'error' => 'Folder not found',
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'ok' => true,
            'id' => (int)$folder['id'],
        ]);
    }


    public function folder(int $id)
    {
        $folder = $this->folders->find($id);
        if (! $folder) return $this->response->setJSON(['ok' => false, 'error' => 'Folder not found'])->setStatusCode(404);

        $files = $this->files->inFolder($id);

        $view = $this->viewMode();
        $html = $this->renderFilesList($files, $id, $view);

        $crumbs = $this->breadcrumbs($id);

        return $this->response->setJSON([
            'ok' => true,
            'html' => $html,
            'folder' => $folder,
            'path' => (string)($folder['path'] ?? ''),
            'breadcrumbs' => $crumbs,
        ]);
    }

    public function createFolder()
    {
        $parentId = (int)($this->request->getPost('parent_id') ?? 0);
        $name = trim((string)$this->request->getPost('name'));

        if ($name === '') {
            return $this->response->setJSON(['ok' => false, 'error' => 'Folder name is required'])->setStatusCode(422);
        }

        $parent = $this->folders->find($parentId);
        if (! $parent) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Parent folder not found'])->setStatusCode(404);
        }

        $slug = url_title($name, '-', true);
        $parentPath = trim((string)$parent['path'], '/');
        $path = $parentPath === '' ? $slug : $parentPath . '/' . $slug;

        // Unique path
        $existing = $this->folders->where('path', $path)->first();
        if ($existing) {
            // add suffix
            $i = 2;
            while ($this->folders->where('path', $path . '-' . $i)->first()) { $i++; }
            $path = $path . '-' . $i;
            $slug = $slug . '-' . $i;
        }

        $id = $this->folders->insert([
            'parent_id' => $parentId,
            'name' => $name,
            'slug' => $slug,
            'path' => $path,
        ], true);

        // create folder on disk
        $full = $this->uploadRoot() . DIRECTORY_SEPARATOR . $path;
        if (! is_dir($full)) {
            @mkdir($full, 0775, true);
        }

        $root = $this->folders->where('path', '')->first();
        $rootId = $root ? (int)$root['id'] : null;
        $tree = $this->folders->buildTree($rootId ? $rootId : null);
        $treeHtml = view('admin/files/_folder_tree', [
            'tree' => $tree,
            'activeFolderId' => (int)$id,
        ]);

        return $this->response->setJSON([
            'ok' => true,
            'id' => $id,
            'treeHtml' => $treeHtml,
        ]);
    }

    public function deleteFolder(int $id)
    {
        $folder = $this->folders->find($id);
        if (! $folder) return $this->response->setJSON(['ok' => false, 'error' => 'Folder not found'])->setStatusCode(404);

        $hasChild = $this->folders->where('parent_id', $id)->countAllResults() > 0;
        $hasFiles = $this->files->where('folder_id', $id)->countAllResults() > 0;
        if ($hasChild || $hasFiles) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Folder is not empty'])->setStatusCode(409);
        }

        $path = trim((string)$folder['path'], '/');
        $full = $this->uploadRoot() . ($path ? DIRECTORY_SEPARATOR . $path : '');
        if ($path && is_dir($full)) {
            @rmdir($full);
        }

        $this->folders->delete($id);

        $root = $this->folders->where('path', '')->first();
        $rootId = $root ? (int)$root['id'] : null;
        $tree = $this->folders->buildTree($rootId ? $rootId : null);
        $treeHtml = view('admin/files/_folder_tree', [
            'tree' => $tree,
            'activeFolderId' => $rootId ?? 0,
        ]);

        return $this->response->setJSON(['ok' => true, 'treeHtml' => $treeHtml]);
    }

    public function upload()
    {
        $folderId = (int)($this->request->getPost('folder_id') ?? 0);
        $folder = $this->folders->find($folderId);
        if (! $folder) return $this->response->setJSON(['ok' => false, 'error' => 'Folder not found'])->setStatusCode(404);

        $uploaded = $this->request->getFiles();
        if (! isset($uploaded['files'])) {
            return $this->response->setJSON(['ok' => false, 'error' => 'No files uploaded'])->setStatusCode(422);
        }

        $items = $uploaded['files'];
        if ($items instanceof UploadedFile) $items = [$items];

        // New uploads append to the end of the current ordering
        $max = $this->files->selectMax('sort_order', 'm')->where('folder_id', $folderId)->first();
        $nextSort = (int)($max['m'] ?? 0) + 1;

        $saved = [];
        foreach ($items as $file) {
            if (! $file instanceof UploadedFile) continue;
            if ($file->hasMoved() || ! $file->isValid()) continue;

            $orig = $file->getClientName();
            $ext  = $file->getClientExtension() ?: $file->getExtension() ?: '';
            $mime = $file->getClientMimeType() ?: $file->getMimeType() ?: '';
            $size = (int)$file->getSize();

            $stored = bin2hex(random_bytes(16));
            if ($ext) $stored .= '.' . strtolower($ext);

            $folderPath = trim((string)$folder['path'], '/');
            $dir = $this->uploadRoot() . ($folderPath ? DIRECTORY_SEPARATOR . $folderPath : '');
            if (! is_dir($dir)) @mkdir($dir, 0775, true);

            $file->move($dir, $stored);

            $id = $this->files->insert([
                'folder_id' => $folderId,
                'stored_name' => $stored,
                'original_name' => $orig,
                'extension' => strtolower($ext),
                'mime' => $mime,
                'size' => $size,
                'title' => pathinfo($orig, PATHINFO_FILENAME),
                'alt' => '',
                'caption' => '',
                'is_public' => 1,
                'sort_order' => $nextSort,
            ], true);

            $nextSort++;

            $saved[] = ['id' => $id, 'name' => $orig];
        }

        $view = $this->viewMode();
        $files = $this->files->inFolder($folderId);
        $html = $this->renderFilesList($files, $folderId, $view);

        return $this->response->setJSON(['ok' => true, 'saved' => $saved, 'html' => $html]);
    }

    public function edit(int $id)
    {
        $file = $this->files->find($id);
        if (! $file) return $this->response->setJSON(['ok' => false, 'error' => 'File not found'])->setStatusCode(404);

        $html = view('admin/files/_edit_modal', ['file' => $file]);
        return $this->response->setJSON(['ok' => true, 'html' => $html]);
    }

    public function update(int $id)
    {
        $file = $this->files->find($id);
        if (! $file) return $this->response->setJSON(['ok' => false, 'error' => 'File not found'])->setStatusCode(404);

        $title = trim((string)$this->request->getPost('title'));
        $alt = trim((string)$this->request->getPost('alt'));
        $caption = trim((string)$this->request->getPost('caption'));
        $isPublic = (int)($this->request->getPost('is_public') ?? 1) ? 1 : 0;

        $newName = trim((string)$this->request->getPost('original_name'));
        $updates = [
            'title' => $title,
            'alt' => $alt,
            'caption' => $caption,
            'is_public' => $isPublic,
        ];

        // Optional rename (rename physical file and update stored_name/original_name)
        if ($newName !== '' && $newName !== $file['original_name']) {
            $folderId = (int)($file['folder_id'] ?? 0);
            $folder = $folderId ? $this->folders->find($folderId) : null;
            $folderPath = $folder ? trim((string)$folder['path'], '/') : '';
            $dir = $this->uploadRoot() . ($folderPath ? DIRECTORY_SEPARATOR . $folderPath : '');

            $ext = pathinfo($newName, PATHINFO_EXTENSION);
            $base = pathinfo($newName, PATHINFO_FILENAME);
            if ($ext === '' && ! empty($file['extension'])) {
                $ext = $file['extension'];
                $newName = $base . '.' . $ext;
            }

            $newStored = bin2hex(random_bytes(16)) . ($ext ? '.' . strtolower($ext) : '');
            $oldFull = $dir . DIRECTORY_SEPARATOR . $file['stored_name'];
            $newFull = $dir . DIRECTORY_SEPARATOR . $newStored;

            if (is_file($oldFull)) {
                @rename($oldFull, $newFull);
                $updates['stored_name'] = $newStored;
                $updates['original_name'] = $newName;
                $updates['extension'] = strtolower((string)$ext);
            }
        }

        // Optional resize (overwrite original image)
        $rw = (int)($this->request->getPost('resize_width') ?? 0);
        $rh = (int)($this->request->getPost('resize_height') ?? 0);
        $onlyDown = (int)($this->request->getPost('resize_only_down') ?? 0) ? true : false;

        $ext = strtolower((string)($file['extension'] ?? ''));
        $isImage = in_array($ext, ['jpg','jpeg','png','webp','gif'], true);

        if ($isImage && $rw > 0 && $rh > 0) {
            $folderId = (int)($file['folder_id'] ?? 0);
            $folder = $folderId ? $this->folders->find($folderId) : null;
            $folderPath = $folder ? trim((string)$folder['path'], '/') : '';
            $dir = $this->uploadRoot() . ($folderPath ? DIRECTORY_SEPARATOR . $folderPath : '');
            $fullPath = $dir . DIRECTORY_SEPARATOR . $file['stored_name'];

            if (is_file($fullPath)) {
                $size = @getimagesize($fullPath);
                $curW = (int)($size[0] ?? 0);
                $curH = (int)($size[1] ?? 0);

                if ($curW > 0 && $curH > 0) {
                    if ($onlyDown) {
                        $rw = min($rw, $curW);
                        $rh = min($rh, $curH);
                    }

                    // Only resize if it actually changes
                    if ($rw !== $curW || $rh !== $curH) {
                        try {
                            $image = \Config\Services::image(); // uses your configured handler (GD/Imagick)
                            $image->withFile($fullPath)
                                ->resize($rw, $rh, false) // false = don't preserve ratio (UI does that)
                                ->save($fullPath);        // overwrite original
                        } catch (\Throwable $e) {
                            return $this->response->setJSON([
                                'ok' => false,
                                'error' => 'Resize failed: ' . $e->getMessage(),
                            ])->setStatusCode(500);
                        }
                    }
                }
            }
        }


        $this->files->update($id, $updates);

        $folderId = (int)($file['folder_id'] ?? 0);
        $view = $this->viewMode();
        $files = $this->files->inFolder($folderId ?: null);
        $html = $this->renderFilesList($files, $folderId, $view);

        return $this->response->setJSON(['ok' => true, 'html' => $html]);
    }

    public function delete(int $id)
    {
        $file = $this->files->find($id);
        if (! $file) return $this->response->setJSON(['ok' => false, 'error' => 'File not found'])->setStatusCode(404);

        $folderId = (int)($file['folder_id'] ?? 0);
        $folder = $folderId ? $this->folders->find($folderId) : null;
        $folderPath = $folder ? trim((string)$folder['path'], '/') : '';
        $dir = $this->uploadRoot() . ($folderPath ? DIRECTORY_SEPARATOR . $folderPath : '');

        $full = $dir . DIRECTORY_SEPARATOR . $file['stored_name'];
        if (is_file($full)) @unlink($full);

        $this->files->delete($id);

        $view = $this->viewMode();
        $files = $this->files->inFolder($folderId ?: null);
        $html = $this->renderFilesList($files, $folderId, $view);

        return $this->response->setJSON(['ok' => true, 'html' => $html]);
    }

    public function search()
    {
        $q = (string)$this->request->getGet('q');
        $results = $this->files->search($q, 100);
        $html = view('admin/files/_search_results', ['files' => $results, 'q' => $q]);

        return $this->response->setJSON(['ok' => true, 'html' => $html, 'count' => count($results)]);
    }

    /** Update per-folder ordering (drag & drop) */
    public function reorder()
    {
        $folderId = (int)($this->request->getPost('folder_id') ?? 0);
        $folder = $this->folders->find($folderId);
        if (! $folder) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Folder not found'])->setStatusCode(404);
        }

        $ids = $this->request->getPost('ids');
        if (! is_array($ids) || empty($ids)) {
            return $this->response->setJSON(['ok' => false, 'error' => 'No ordering received'])->setStatusCode(422);
        }

        // Normalize to int list
        $ordered = [];
        foreach ($ids as $v) {
            $n = (int)$v;
            if ($n > 0) $ordered[] = $n;
        }
        if (empty($ordered)) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Invalid ordering'])->setStatusCode(422);
        }

        // Ensure all files belong to this folder
        $count = $this->files->where('folder_id', $folderId)->whereIn('id', $ordered)->countAllResults();
        if ($count !== count($ordered)) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Ordering contains invalid file IDs'])->setStatusCode(409);
        }

        $db = $this->files->db;
        $db->transStart();
        $i = 1;
        foreach ($ordered as $id) {
            $db->table($this->files->getTable())
                ->where('id', $id)
                ->update(['sort_order' => $i]);
            $i++;
        }
        $db->transComplete();
        if ($db->transStatus() === false) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Failed to save ordering'])->setStatusCode(500);
        }

        $view = $this->viewMode();
        $files = $this->files->inFolder($folderId);
        $html = $this->renderFilesList($files, $folderId, $view);

        return $this->response->setJSON(['ok' => true, 'html' => $html]);
    }

    /** Serve the original file (protected behind admin auth) */
    public function raw(int $id)
    {
        $file = $this->files->find($id);
        if (! $file) {
            return $this->response->setStatusCode(404);
        }

        $folderId = (int)($file['folder_id'] ?? 0);
        $folder = $folderId ? $this->folders->find($folderId) : null;
        $folderPath = $folder ? trim((string)$folder['path'], '/') : '';
        $dir = $this->uploadRoot() . ($folderPath ? DIRECTORY_SEPARATOR . $folderPath : '');
        $full = $dir . DIRECTORY_SEPARATOR . ($file['stored_name'] ?? '');
        if (! is_file($full)) {
            return $this->response->setStatusCode(404);
        }

        $name = (string)($file['original_name'] ?? basename($full));
        return $this->response->download($full, null)->setFileName($name);
    }

    /** Serve a small thumbnail for images, cached under writable/uploads/.thumbs */
    public function thumb(int $id)
    {
        $file = $this->files->find($id);
        if (! $file) {
            return $this->response->setStatusCode(404);
        }

        $mime = (string)($file['mime'] ?? '');
        if (stripos($mime, 'image/') !== 0) {
            return $this->response->setStatusCode(204);
        }

        $size = (int)($this->request->getGet('s') ?? 160);
        if ($size < 48) $size = 48;
        if ($size > 512) $size = 512;

        $folderId = (int)($file['folder_id'] ?? 0);
        $folder = $folderId ? $this->folders->find($folderId) : null;
        $folderPath = $folder ? trim((string)$folder['path'], '/') : '';
        $dir = $this->uploadRoot() . ($folderPath ? DIRECTORY_SEPARATOR . $folderPath : '');
        $src = $dir . DIRECTORY_SEPARATOR . ($file['stored_name'] ?? '');
        if (! is_file($src)) {
            return $this->response->setStatusCode(404);
        }

        $cacheDir = $this->uploadRoot() . DIRECTORY_SEPARATOR . '.thumbs';
        if (! is_dir($cacheDir)) @mkdir($cacheDir, 0775, true);
        $cache = $cacheDir . DIRECTORY_SEPARATOR . $id . '_' . $size . '.jpg';

        if (! is_file($cache) || filemtime($cache) < filemtime($src)) {
            // Generate thumbnail
            if (! function_exists('imagecreatefromstring')) {
                return $this->response->download($src, null);
            }
            $bytes = @file_get_contents($src);
            if ($bytes === false) {
                return $this->response->setStatusCode(404);
            }
            $im = @imagecreatefromstring($bytes);
            if (! $im) {
                return $this->response->setStatusCode(204);
            }

            $w = imagesx($im);
            $h = imagesy($im);
            $scale = min($size / max(1, $w), $size / max(1, $h));
            $tw = max(1, (int)floor($w * $scale));
            $th = max(1, (int)floor($h * $scale));

            $thumb = imagecreatetruecolor($tw, $th);
            imagecopyresampled($thumb, $im, 0, 0, 0, 0, $tw, $th, $w, $h);
            imagejpeg($thumb, $cache, 82);
            imagedestroy($thumb);
            imagedestroy($im);
        }

        $this->response->setHeader('Content-Type', 'image/jpeg');
        $this->response->setHeader('Cache-Control', 'max-age=86400, public');
        return $this->response->setBody((string)@file_get_contents($cache));
    }

    protected function uploadRoot(): string
    {
        $root = WRITEPATH . 'uploads';
        if (! is_dir($root)) @mkdir($root, 0775, true);
        return rtrim($root, '\\/ ');
    }

    protected function breadcrumbs(int $folderId): array
    {
        $crumbs = [];
        $cur = $this->folders->find($folderId);
        while ($cur) {
            $crumbs[] = ['id' => (int)$cur['id'], 'name' => $cur['name']];
            $pid = $cur['parent_id'] ?? null;
            $cur = $pid ? $this->folders->find((int)$pid) : null;
        }
        return array_reverse($crumbs);
    }

    protected function viewMode(): string
    {
        $view = (string)($this->request->getGet('view') ?? $this->request->getPost('view') ?? 'table');
        return in_array($view, ['table', 'cards', 'columns'], true) ? $view : 'table';
    }

    protected function renderFilesList(array $files, ?int $activeFolderId, string $view): string
    {
        $map = [
            'table' => 'admin/files/_files_table',
            'cards' => 'admin/files/_files_cards',
            'columns' => 'admin/files/_files_columns',
        ];
        $tpl = $map[$view] ?? $map['table'];
        return view($tpl, ['files' => $files, 'activeFolderId' => $activeFolderId]);
    }

    /**
     * Simple image picker for WYSIWYG editors.
     * Uses postMessage to return the chosen image URL to the parent window.
     */
    public function picker()
    {
        $folderId = (int) ($this->request->getGet('folder_id') ?? 0);
        $q = trim((string) ($this->request->getGet('q') ?? ''));

        $model = new \App\Models\CmsFileModel();
        $builder = $model->where('folder_id', $folderId)
                         ->like('mime', 'image/', 'after');

        if ($q !== '') {
            $builder->groupStart()
                ->like('original_name', $q)
                ->orLike('title', $q)
                ->orLike('alt', $q)
                ->groupEnd();
        }

        $files = $builder->orderBy('sort_order', 'ASC')->findAll(200);

        return view('admin/files/picker', [
            'files' => $files,
            'q'     => $q,
        ]);
    }


}
