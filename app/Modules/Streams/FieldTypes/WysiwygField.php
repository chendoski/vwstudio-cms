<?php

namespace App\Modules\Streams\FieldTypes;

class WysiwygField extends BaseFieldType
{
    public function type(): string { return 'wysiwyg'; }
    public function label(): string { return 'WYSIWYG'; }

    public function render(string $name, $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $rows = (int)($config['rows'] ?? 10);

        $control = '<textarea class="form-control" name="' . esc($name) . '" rows="' . max(4, $rows) . '">'
            . esc((string)($value ?? ''))
            . '</textarea>';

        $help = $meta['help'] ?? 'Plain textarea for now (swap to a JS editor later).';

        return $this->wrap($name, $label, $control, $help);
    }

    public function toStorage($raw, array $config = [], array $meta = [])
    {
        $raw = (string)$raw;
        return $raw === '' ? null : $raw;
    }

    public function forgeColumn(array $config = []): array
    {
        return ['type' => 'LONGTEXT', 'null' => true];
    }
}
