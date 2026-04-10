<?php

use App\Models\UserModel;

if (! function_exists('auth_user')) {
    function auth_user(): ?array
    {
        $id = session()->get('admin_user_id');
        if (! $id) return null;

        $m = new UserModel();
        return $m->find((int) $id) ?: null;
    }
}

if (! function_exists('auth_check')) {
    function auth_check(): bool
    {
        return (bool) session()->get('admin_user_id');
    }
}
