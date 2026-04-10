<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $path = trim($request->getUri()->getPath(), '/');

        if (str_starts_with($path, 'admin/login') || str_starts_with($path, 'admin/logout')) {
            return null;
        }

        if (! session()->get('admin_user_id')) {
            $return = '/' . $path;
            return redirect()->to('/admin/login?return=' . urlencode($return));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
