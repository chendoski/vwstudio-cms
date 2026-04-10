<?php

namespace App\Modules\Streams\Services;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Database;
use App\Modules\Streams\Models\StreamModel;

class EntryRepository
{
    private string $streamSlug;
    private array $stream; // id, slug, name
    private string $table;
    private $db;
    private $pager;

    public function __construct(string $streamSlug)
    {
        $this->streamSlug = $streamSlug;
        $this->db = Database::connect();

        $stream = (new StreamModel())
            ->select('id, stream_slug AS slug, stream_name AS name')
            ->where('stream_slug', $streamSlug)
            ->first();

        if (! $stream) {
            throw new \RuntimeException('Stream not found: ' . $streamSlug);
        }

        $this->stream = $stream;

        $schema = new SchemaManager();
        $this->table = $schema->streamTable($streamSlug);
    }

    public function builder(): BaseBuilder
    {
        return $this->db->table($this->table);
    }

    public function pager()
    {
        return $this->pager;
    }

    public function paginate(int $perPage = 25): array
    {
        // Naive pagination without CI Model; keeps scaffold simple.
        $page = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        $builder = $this->builder();
        $total = (int) $builder->countAllResults(false);
        $rows = $builder->orderBy('id', 'DESC')->get($perPage, $offset)->getResultArray();

        // Build a tiny pager-like object compatible with $pager->links()
        $this->pager = new class($page, $perPage, $total) {
            public function __construct(private int $page, private int $perPage, private int $total) {}
            public function links(): string
            {
                $pages = (int) ceil($this->total / max(1, $this->perPage));
                if ($pages <= 1) {
                    return '';
                }

                $html = '<nav aria-label="Entries pagination" style="margin-top:1rem"><ul class="pagination pagination-sm">';
                for ($i = 1; $i <= $pages; $i++) {
                    $active = $i === $this->page ? ' active' : '';
                    $html .= '<li class="page-item' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                }
                $html .= '</ul></nav>';
                return $html;
            }
        };

        return $rows;
    }

    /**
     * Returns assigned fields for this stream (joined with data_fields).
     */
    public function assignedFields(): array
    {
        $assignTable = $this->db->prefixTable('data_field_assignments') . ' a';
        $fieldsTable = $this->db->prefixTable('data_fields') . ' f';

        return $this->db->table($assignTable)
            ->select([
                'a.id AS assignment_id',
                'a.sort_order',
                'a.field_name AS assignment_label',
                'a.instructions',
                'a.is_required',
                'a.is_unique',
                'f.id AS field_id',
                'f.field_name',
                'f.field_slug',
                'f.field_type',
                'f.field_data',
            ])
            ->join($fieldsTable, 'f.id = a.field_id', 'left')
            ->where('a.stream_id', $this->stream['id'])
            ->orderBy('a.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function buildAdminForm(?array $values = null): string
    {
        $values = $values ?? [];

        $assignments = $this->assignedFields();
        if (! $assignments) {
            return '<div class="alert alert-info">No fields assigned yet.</div>';
        }

        $registry = new FieldTypeRegistry();

        $html = '';
        foreach ($assignments as $a) {
            $type = $registry->get((string) ($a['field_type'] ?? ''));
            if (! $type) {
                continue;
            }

            $config = $this->decodeFieldData($a['field_data'] ?? null);
            $slug = (string) ($a['field_slug'] ?? '');
            if ($slug === '') {
                continue;
            }

            $label = (string) ($a['assignment_label'] ?: ($a['field_name'] ?? $slug));
            $instructions = trim((string) ($a['instructions'] ?? ''));

            $html .= '<div class="mb-3">';
            $html .= $type->render($slug, $values[$slug] ?? null, $config, [
                'label' => $label,
                'required' => (($a['is_required'] ?? 'no') === 'yes'),
            ]);
            if ($instructions !== '') {
                $html .= '<div class="form-text">' . esc($instructions) . '</div>';
            }
            $html .= '</div>';
        }

        return $html;
    }

    public function createFromRequest(IncomingRequest $request): array
    {
        try {
            $data = [
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $registry = new FieldTypeRegistry();
            foreach ($this->assignedFields() as $a) {
                $slug = (string) ($a['field_slug'] ?? '');
                if ($slug === '') {
                    continue;
                }

                $type = $registry->get((string) ($a['field_type'] ?? ''));
                if (! $type) {
                    continue;
                }

                $config = $this->decodeFieldData($a['field_data'] ?? null);
                $raw = $request->getPost($slug);

                $data[$slug] = $type->toStorage($raw, $config, [
                    'required' => (($a['is_required'] ?? 'no') === 'yes'),
                ]);
            }

            $this->builder()->insert($data);
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function find(int $id): ?array
    {
        $row = $this->builder()->where('id', $id)->get()->getRowArray();
        return $row ?: null;
    }

    public function updateFromRequest(int $id, IncomingRequest $request): array
    {
        try {
            $data = [
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $registry = new FieldTypeRegistry();
            foreach ($this->assignedFields() as $a) {
                $slug = (string) ($a['field_slug'] ?? '');
                if ($slug === '') {
                    continue;
                }

                $type = $registry->get((string) ($a['field_type'] ?? ''));
                if (! $type) {
                    continue;
                }

                $config = $this->decodeFieldData($a['field_data'] ?? null);
                $raw = $request->getPost($slug);

                $data[$slug] = $type->toStorage($raw, $config, [
                    'required' => (($a['is_required'] ?? 'no') === 'yes'),
                ]);
            }

            $this->builder()->where('id', $id)->update($data);
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function delete(int $id): bool
    {
        return (bool) $this->builder()->where('id', $id)->delete();
    }

    private function decodeFieldData($raw): array
    {
        if ($raw === null || $raw === '') {
            return [];
        }

        if (is_string($raw)) {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                return $json;
            }

            // Try PHP serialize (legacy Pyro)
            try {
                $val = @unserialize($raw, ['allowed_classes' => false]);
                if (is_array($val)) {
                    return $val;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        return [];
    }
}
