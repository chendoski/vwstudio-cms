<?php

namespace App\Modules\Streams\FieldTypes;

class DateTimeField extends BaseFieldType
{
    public function type(): string { return 'datetime'; }

    public function label(): string { return 'Datetime'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        return [
            $fieldSlug => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        // HTML expects local datetime (no timezone). We'll accept raw.
        $control = '<input id="' . $this->esc($name) . '" class="form-control" type="datetime-local" name="' . $this->esc($name) . '" value="' . $this->esc($value ?? '') . '">';
        return $this->wrap($name, $label, $control, $meta['help'] ?? null);
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        $v = trim((string)$value);
        return $v === '' ? null : $v;
    }
}
