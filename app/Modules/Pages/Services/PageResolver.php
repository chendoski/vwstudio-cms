<?php

namespace App\Modules\Pages\Services;

use App\Modules\Pages\Models\PageModel;
use App\Modules\Pages\Models\PageTypeModel;
use App\Modules\Streams\Models\StreamModel;

class PageResolver
{
    public function resolve(string $path): array
    {
        $path = trim($path);
        $path = ltrim($path, '/');
        $path = rtrim($path, '/');

        $pages = new PageModel();

        // Home
        if ($path === '') {
            $page = $pages->where('is_home', 1)->where('status', 'live')->first();
            if (! $page) {
                $page = $pages->where('is_home', 1)->first();
            }
            if ($page) {
                return $this->hydrate($page, []);
            }
        }

        $segments = ($path === '') ? [] : explode('/', $path);

        // Exact URI match first
        $page = $pages->where('uri', $path)->where('status', 'live')->first();
        if ($page) {
            return $this->hydrate($page, []);
        }

        // Non-strict uri match: find the longest matching uri where strict_uri=0
        for ($i = count($segments); $i >= 1; $i--) {
            $candidate = implode('/', array_slice($segments, 0, $i));
            $page = $pages->where('uri', $candidate)->where('status', 'live')->first();
            if ($page && ((int)($page['strict_uri'] ?? 1) === 0)) {
                $params = array_slice($segments, $i);
                return $this->hydrate($page, $params);
            }
        }

        // 404 page (slug 404 per Pyro docs)
        $notFound = $pages->where('slug', '404')->first();
        if ($notFound) {
            $payload = $this->hydrate($notFound, []);
            $payload['is_404'] = true;
            return $payload;
        }

        return [
            'page' => null,
            'type' => null,
            'entry' => null,
            'params' => [],
            'is_404' => true,
        ];
    }

    private function hydrate(array $page, array $params): array
    {
        $type = null;
        $entry = null;

        $typeId = (int)($page['type_id'] ?? 0);
        if ($typeId > 0) {
            $type = (new PageTypeModel())->find($typeId);
            if ($type) {
                $streamId = (int)($type['stream_id'] ?? 0);
                if ($streamId > 0 && ! empty($page['entry_id'])) {
                    try {
                        $repo = new LegacyEntryRepository($streamId);
                        $entry = $repo->entry((int)$page['entry_id']);
                    } catch (\Throwable $e) {
                        // swallow - show page shell without entry
                        $entry = null;
                    }
                }
            }
        }

        return [
            'page' => $page,
            'type' => $type,
            'entry' => $entry,
            'params' => $params,
            'is_404' => false,
        ];
    }
}
