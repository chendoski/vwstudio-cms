<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Blog extends Controller
{
    /**
     * /blog
     * /blog/page/2
     */
    public function index(int $page = 1)
    {
        return $this->renderListing([
            'mode' => 'all',
            'page' => $page,
        ]);
    }

    /**
     * /blog/{category}
     * /blog/{category}/page/2
     */
    public function category(string $categorySlug, int $page = 1)
    {
        // categorySlug comes from the URL segment after /blog/
        return $this->renderListing([
            'mode' => 'category',
            'categorySlug' => $categorySlug,
            'page' => $page,
        ]);
    }

    /**
     * /blog/search/{query}
     * /blog/search/{query}/page/2
     */
    public function search(string $query, int $page = 1)
    {
        return $this->renderListing([
            'mode' => 'search',
            'q' => $query,
            'page' => $page,
        ]);
    }

    /**
     * Optional (recommended): post detail
     * /post/{slug}  (avoids collision with /blog/{category})
     */
    public function show(string $slug)
    {
        $slug = trim($slug);
        if ($slug === '') {
            return redirect()->to('/blog');
        }

        $db = db_connect();

        $post = $db->table('default_blog p')
            ->select('p.*, c.title as category_title, c.slug as category_slug')
            ->join('default_blog_categories c', 'c.id = p.category_id', 'left')
            ->where('p.status', 'live')
            ->where('p.slug', $slug)
            ->get()
            ->getRowArray();

        if (! $post) {
            return $this->response->setStatusCode(404)->setBody('Post not found');
        }

        return view('blog/show', [
            'title' => $post['title'] ?? 'Blog Post',
            'post'  => $post,
        ]);
    }

    // -------------------------
    // Internal listing renderer
    // -------------------------

    protected function renderListing(array $opts)
    {
        $db = db_connect();

        $mode = $opts['mode'] ?? 'all';
        $page = max(1, (int)($opts['page'] ?? 1));

        $perPage = (int)($this->request->getGet('per_page') ?? 10);
        $perPage = max(3, min(50, $perPage));

        // All categories (for nav + resolving /blog/{category})
        $categories = $db->table('default_blog_categories')
            ->select('id, title, slug')
            ->orderBy('title', 'asc')
            ->get()
            ->getResultArray();

        $category = null;
        $categoryId = null;

        if ($mode === 'category') {
            $categorySlug = (string)($opts['categorySlug'] ?? '');
            $category = $db->table('default_blog_categories')
                ->select('id, title, slug')
                ->where('slug', $categorySlug)
                ->get()
                ->getRowArray();

            $categoryId = $category['id'] ?? null;

            // If category doesn't exist, 404 (better than showing empty silently)
            if (! $categoryId) {
                return $this->response->setStatusCode(404)->setBody('Category not found');
            }
        }

        $qRaw = '';
        if ($mode === 'search') {
            $qRaw = urldecode((string)($opts['q'] ?? ''));
            $qRaw = trim($qRaw);
        }

        // Base query
        $base = $db->table('default_blog p')
            ->select('p.*, c.title as category_title, c.slug as category_slug')
            ->join('default_blog_categories c', 'c.id = p.category_id', 'left')
            ->where('p.status', 'live');

        if ($mode === 'category') {
            $base->where('p.category_id', (int)$categoryId);
        }

        if ($mode === 'search' && $qRaw !== '') {
            $base->groupStart()
                ->like('p.title', $qRaw)
                ->orLike('p.slug', $qRaw)
                ->orLike('p.intro', $qRaw)
                ->orLike('p.body', $qRaw)
                ->orLike('p.keywords', $qRaw)
                ->groupEnd();
        }

        // Count total (fresh builder)
        $countB = $db->table('default_blog p')
            ->select('p.id')
            ->join('default_blog_categories c', 'c.id = p.category_id', 'left')
            ->where('p.status', 'live');

        if ($mode === 'category') {
            $countB->where('p.category_id', (int)$categoryId);
        }

        if ($mode === 'search' && $qRaw !== '') {
            $countB->groupStart()
                ->like('p.title', $qRaw)
                ->orLike('p.slug', $qRaw)
                ->orLike('p.intro', $qRaw)
                ->orLike('p.body', $qRaw)
                ->orLike('p.keywords', $qRaw)
                ->groupEnd();
        }

        $total = (int)$countB->countAllResults();

        $lastPage = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($lastPage, $page));
        $offset = ($page - 1) * $perPage;

        $rows = $base
            ->orderBy('COALESCE(p.updated, p.created) DESC', '', false)
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        // Pretty base path for pagination links
        // /blog
        // /blog/{category}
        // /blog/search/{query}
        $basePath = '/blog';
        $heading = 'Blog';

        if ($mode === 'category') {
            $basePath = '/blog/' . ($category['slug'] ?? '');
            $heading = $category['title'] ?? 'Category';
        } elseif ($mode === 'search') {
            $basePath = '/blog/search/' . rawurlencode($qRaw);
            $heading = $qRaw !== '' ? ('Search: ' . $qRaw) : 'Search';
        }

        return view('blog/index', [
            'title'      => $heading,
            'rows'       => $rows,
            'categories' => $categories,
            'category'   => $category,
            'mode'       => $mode,
            'q'          => $qRaw,
            'page'       => $page,
            'perPage'    => $perPage,
            'total'      => $total,
            'lastPage'   => $lastPage,
            'basePath'   => $basePath,
        ]);
    }
}
