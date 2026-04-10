<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

class PageResolver
{
    protected BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function resolve(string $uri): ?array
    {
        // Normalize URI
        $uri = trim($uri, '/');

        // 1. Resolve page
        $page = $this->db->table('pages')
            ->where('uri', $uri === '' ? '/' : $uri)
            ->where('status', 'live')
            ->get()
            ->getRowArray();

        if (!$page) {
            return null;
        }

        // 2. Load page type
        $type = $this->db->table('page_types')
            ->where('id', $page['type_id'])
            ->get()
            ->getRowArray();

        // 3. Load stream
        $stream = $this->db->table('data_streams')
            ->where('id', $type['stream_id'])
            ->get()
            ->getRowArray();

        // 4. Load entry
        $entry = [];
        if (!empty($stream)) {
            $entryTable = $this->db->getPrefix() . $stream['stream_slug'];

            $entry = $this->db->table($entryTable)
                ->where('id', $page['entry_id'])
                ->get()
                ->getRowArray() ?? [];
        }

        // 5. Determine layout (THIS answers your question)
        $layout =
            // Page-level override (future-proofing)
            (!empty($page['theme_layout']) ? $page['theme_layout'] : null)
            // Page Type layout
            ?? (!empty($type['theme_layout']) ? $type['theme_layout'] : null)
            // Fallback
            ?? 'default';

        // 6. Meta merge (page overrides type)
        $meta = [
            'title'       => $page['meta_title']
                ?: $type['meta_title']
                    ?: $page['title'],

            'description' => $page['meta_description']
                ?: $type['meta_description'],

            'keywords'    => $page['meta_keywords']
                ?: $type['meta_keywords'],

            'no_index'    => !empty(
            $page['meta_robots_no_index']
                ?: $type['meta_robots_no_index']
            ),

            'no_follow'   => !empty(
            $page['meta_robots_no_follow']
                ?: $type['meta_robots_no_follow']
            ),
        ];

        return [
            'page'   => $page,
            'type'   => $type,
            'entry'  => $entry,
            'meta'   => $meta,
            'layout' => $layout, // ← returned here
        ];
    }
}
