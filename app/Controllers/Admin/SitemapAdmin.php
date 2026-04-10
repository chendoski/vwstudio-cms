<?php

namespace App\Controllers\Admin;

use App\Models\PageModel;
use CodeIgniter\Controller;

class SitemapAdmin extends Controller
{
    public function index()
    {
        $liveCount = (new PageModel())->where('status', 'live')->countAllResults(false);

        return view('admin/structure/sitemap', [
            'title' => 'Sitemap',
            'heading' => 'Sitemap',
            'subheading' => 'Generate & preview your XML sitemap',
            'active' => 'sitemap',
            'liveCount' => $liveCount,
        ]);
    }

    /**
     * In PyroCMS the sitemap is generated dynamically; we keep parity by
     * redirecting admins to the live XML endpoint.
     */
    public function build()
    {
        return redirect()->to('/sitemap.xml');
    }
}
