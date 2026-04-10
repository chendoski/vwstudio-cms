<?php

namespace App\Services;

use Config\Database;

class PageViewService
{
    public function record(array $page, string $uri, ?object $request = null): void
    {
        $request = $request ?? service('request');
        $db = Database::connect();
        $table = $db->prefixTable('page_views');
        if (! $db->tableExists($table)) {
            return;
        }

        $db->table('page_views')->insert([
            'page_id' => (int) ($page['id'] ?? 0),
            'uri' => $uri !== '' ? $uri : '/',
            'title' => (string) ($page['title'] ?? ''),
            'referrer' => method_exists($request, 'getServer') ? (string) ($request->getServer('HTTP_REFERER') ?? '') : '',
            'ip_address' => method_exists($request, 'getIPAddress') ? (string) $request->getIPAddress() : '',
            'user_agent' => method_exists($request, 'getUserAgent') ? (string) $request->getUserAgent() : '',
            'viewed_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
