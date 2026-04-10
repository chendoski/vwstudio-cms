<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Modules\Pages\Services\PageResolver;
use App\Services\PageViewService;
use App\Services\ThemeEngine;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
    public function index()
    {
        return $this->view('');
    }

    public function view(string $uri = '')
    {
        if (str_starts_with($uri, 'admin')) {
            throw PageNotFoundException::forPageNotFound();
        }

        $resolver = new PageResolver();
        $resolved = $resolver->resolve($uri);

        if (! $resolved) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (($resolved['page']['status'] ?? 'live') === 'live') {
            (new PageViewService())->record($resolved['page'] ?? [], $uri, $this->request);
        }

        return (new ThemeEngine())->render($resolved);
    }
}
