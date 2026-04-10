<?php

namespace App\Modules\Streams\FieldTypes;

class TextareaField extends BaseFieldType
{
    public function type(): string { return 'textarea'; }

    public function label(): string { return 'Textarea'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        return [
            $fieldSlug => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $rows = (int)($config['rows'] ?? 4);
        $rows = max(2, min(30, $rows));
        $control = '<textarea id="' . $this->esc($name) . '" class="form-control" name="' . $this->esc($name) . '" rows="' . $rows . '">' . $this->esc($value ?? '') . '</textarea>';
        return $this->wrap($name, $label, $control, $meta['help'] ?? null);
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        $v = trim((string)$value);
        return $v === '' ? null : $v;
    }
}
