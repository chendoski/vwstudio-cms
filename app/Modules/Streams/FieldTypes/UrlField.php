<?php

namespace App\Modules\Streams\FieldTypes;

class UrlField extends BaseFieldType
{
    public function type(): string { return 'url'; }

    public function label(): string { return 'URL'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        return [
            $fieldSlug => [
                'type' => 'VARCHAR',
                'constraint' => 2048,
                'null' => true,
            ],
        ];
    }

    public function rules(array $config = [], array $meta = []): array
    {
        return ['valid_url_strict'];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $placeholder = $config['placeholder'] ?? 'https://';
        $control = '<input id="' . $this->esc($name) . '" class="form-control" type="url" name="' . $this->esc($name) . '" value="' . $this->esc($value ?? '') . '" placeholder="' . $this->esc($placeholder) . '">';
        return $this->wrap($name, $label, $control, $meta['help'] ?? null);
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        $v = trim((string)$value);
        return $v === '' ? null : $v;
    }
}
