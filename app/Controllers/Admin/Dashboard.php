<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogPostModel;
use App\Models\UserModel;
use App\Modules\Pages\Models\PageModel;
use App\Modules\Forms\Models\FormModel;
use App\Modules\Streams\Services\SchemaManager;
use Config\Database;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $pageModel = new PageModel();
        $userModel = new UserModel();
        $formModel = new FormModel();
        $blogModel = new BlogPostModel();

        $submissionTable = (new SchemaManager())->streamTable('form_submissions');
        $hasSubmissions = $db->tableExists($submissionTable);
        $hasPageViews = $db->tableExists($db->prefixTable('page_views'));

        $recentSubmissions = $hasSubmissions
            ? $db->table('streams_form_submissions')->select('id, form_name, name, email, submitted_at, status, is_read')->orderBy('submitted_at', 'DESC')->orderBy('id', 'DESC')->limit(10)->get()->getResultArray()
            : [];

        $topPages = $hasPageViews
            ? $db->table('page_views')->select('uri, MAX(title) AS title, COUNT(*) AS views')->groupBy('uri')->orderBy('views', 'DESC')->limit(10)->get()->getResultArray()
            : [];

        $today = date('Y-m-d 00:00:00');
        $week = date('Y-m-d 00:00:00', strtotime('-6 days'));
        $month = date('Y-m-01 00:00:00');

        $traffic = [
            'today' => $hasPageViews ? (int) $db->table('page_views')->where('viewed_at >=', $today)->countAllResults() : 0,
            'week' => $hasPageViews ? (int) $db->table('page_views')->where('viewed_at >=', $week)->countAllResults() : 0,
            'month' => $hasPageViews ? (int) $db->table('page_views')->where('viewed_at >=', $month)->countAllResults() : 0,
            'total' => $hasPageViews ? (int) $db->table('page_views')->countAllResults() : 0,
        ];

        $pages = $pageModel->findAll();
        $recentPages = array_map(function (array $page): array {
            return [
                'type' => 'Page',
                'title' => (string) ($page['title'] ?? ''),
                'updated_on' => (int) ($page['updated_on'] ?? 0),
                'url' => '/admin/content/pages/edit/' . (int) $page['id'],
            ];
        }, $pages);

        $recentPosts = array_map(function (array $post): array {
            return [
                'type' => 'Blog',
                'title' => (string) ($post['title'] ?? ''),
                'updated_on' => (int) ($post['updated_on'] ?? $post['created_on'] ?? 0),
                'url' => '/admin/content/blog/edit/' . (int) $post['id'],
            ];
        }, $blogModel->orderBy('updated_on', 'DESC')->limit(5)->findAll());

        $recentContent = array_slice(array_values(array_filter(array_merge($recentPages, $recentPosts), static fn(array $item) => $item['updated_on'] > 0)), 0, 20);
        usort($recentContent, static fn(array $a, array $b) => $b['updated_on'] <=> $a['updated_on']);
        $recentContent = array_slice($recentContent, 0, 8);

        $draftPages = array_values(array_filter($pages, static fn(array $page) => ($page['status'] ?? '') !== 'live'));
        $latestUsers = $userModel->orderBy('created_at', 'DESC')->limit(8)->findAll();

        $stats = [
            'pages_total' => count($pages),
            'pages_live' => count(array_filter($pages, static fn(array $page) => ($page['status'] ?? '') === 'live')),
            'pages_draft' => count($draftPages),
            'forms_total' => $formModel->countAllResults(),
            'users_total' => $userModel->countAllResults(),
            'blog_total' => $blogModel->countAllResults(),
        ];

        $system = [
            'php' => PHP_VERSION,
            'ci' => \CodeIgniter\CodeIgniter::CI_VERSION,
            'disk_free_gb' => round((float) disk_free_space(ROOTPATH) / 1073741824, 2),
            'disk_total_gb' => round((float) disk_total_space(ROOTPATH) / 1073741824, 2),
            'cache_writable' => is_writable(WRITEPATH . 'cache'),
        ];

        return view('admin/dashboard/index', [
            'title' => 'Dashboard',
            'heading' => 'Dashboard',
            'active' => 'dashboard',
            'recentSubmissions' => $recentSubmissions,
            'topPages' => $topPages,
            'traffic' => $traffic,
            'recentContent' => $recentContent,
            'latestUsers' => $latestUsers,
            'stats' => $stats,
            'system' => $system,
        ]);
    }
}
