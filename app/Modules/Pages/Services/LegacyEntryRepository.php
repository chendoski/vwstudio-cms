<?php

namespace App\Modules\Pages\Services;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\Config as Database;
use CodeIgniter\HTTP\IncomingRequest;
use App\Modules\Streams\Models\StreamModel;
use App\Modules\Streams\Services\FieldTypeRegistry;

class LegacyEntryRepository
{
    private $db;
    private array $stream;
    private string $table;

    public function __construct(int $streamId)
    {
        $this->db = Database::connect();

        $stream = (new StreamModel())->find($streamId);
        if (! $stream) {
            throw new \RuntimeException('Stream not found (id): ' . $streamId);
        }

        $slug = (string) ($stream['stream_slug'] ?? $stream['slug'] ?? '');
        if ($slug === '') {
            throw new \RuntimeException('Stream slug missing for stream id: ' . $streamId);
        }

        $this->stream = $stream;
        $this->table  = $this->db->getPrefix() . $slug;
    }

    public function table(): string
    {
        return $this->table;
    }

    public function builder(): BaseBuilder
    {
        return $this->db->table($this->table);
    }

    public function entry(int $id): ?array
    {
        $row = $this->builder()->where('id', $id)->get()->getRowArray();
        return $row ?: null;
    }

    private function assignedFields(): array
    {
        return $this->db->table('data_field_assignments a')
            ->select('a.*, f.field_slug, f.field_name, f.field_type, f.field_data')
            ->join('data_fields f', 'f.id = a.field_id', 'left')
            ->where('a.stream_id', (int) ($this->stream['id'] ?? $this->stream['stream_id'] ?? 0))
            ->orderBy('a.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function decodeFieldData($raw): array
    {
        if ($raw === null || $raw === '') {
            return [];
        }

        if (is_array($raw)) {
            return $raw;
        }

        if (is_string($raw)) {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                return $json;
            }

            try {
                $val = @unserialize($raw, ['allowed_classes' => false]);
                if (is_array($val)) {
                    return $val;
                }
            } catch (\Throwable $e) {
            }
        }

        return [];
    }

    private function inputName(string $slug): string
    {
        return 'entry_' . $slug;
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
            $slug   = (string) ($a['field_slug'] ?? '');
            if ($slug === '') {
                continue;
            }

            $label = (string) (($a['assignment_label'] ?? '') ?: ($a['field_name'] ?? $slug));
            $instructions = trim((string) ($a['instructions'] ?? ''));

            $html .= '<div class="mb-3">';
            $html .= $type->render($this->inputName($slug), $values[$slug] ?? null, $config, [
                'label'    => $label,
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
        $data = [];
        $cols = array_flip($this->tableColumns());

        if (isset($cols['created'])) {
            $data['created'] = date('Y-m-d H:i:s');
        }

        if (isset($cols['updated'])) {
            $data['updated'] = date('Y-m-d H:i:s');
        }

        $registry = new FieldTypeRegistry();

        foreach ($this->assignedFields() as $a) {
            $slug = (string) ($a['field_slug'] ?? '');
            if ($slug === '') {
                continue;
            }

            if (! isset($cols[$slug])) {
                continue;
            }

            $type = $registry->get((string) ($a['field_type'] ?? ''));
            if (! $type) {
                continue;
            }

            $config = $this->decodeFieldData($a['field_data'] ?? null);
            $value  = $request->getPost($this->inputName($slug));

            if ($value === null && ($a['field_type'] ?? '') === 'boolean') {
                $value = 0;
            }

            $data[$slug] = $type->toStorage($value, $config, $a);
        }

        return $data;
    }

    public function updateFromRequest(IncomingRequest $request): array
    {
        $data = [];
        $cols = array_flip($this->tableColumns());

        if (isset($cols['updated'])) {
            $data['updated'] = date('Y-m-d H:i:s');
        }

        $registry = new FieldTypeRegistry();

        foreach ($this->assignedFields() as $a) {
            $slug = (string) ($a['field_slug'] ?? '');
            if ($slug === '') {
                continue;
            }

            if (! isset($cols[$slug])) {
                continue;
            }

            $type = $registry->get((string) ($a['field_type'] ?? ''));
            if (! $type) {
                continue;
            }

            $config = $this->decodeFieldData($a['field_data'] ?? null);
            $value  = $request->getPost($this->inputName($slug));

            if ($value === null && ($a['field_type'] ?? '') === 'boolean') {
                $value = 0;
            }

            $data[$slug] = $type->toStorage($value, $config, $a);
        }

        return $data;
    }

    private function tableColumns(): array
    {
        return $this->db->getFieldNames($this->table);
    }
}