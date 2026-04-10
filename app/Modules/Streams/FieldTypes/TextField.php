<?php

namespace App\Modules\Streams\FieldTypes;

class TextField extends BaseFieldType
{
    public function type(): string { return 'text'; }

    public function label(): string { return 'Text'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        $len = (int)($config['max_length'] ?? 255);
        $len = max(1, min(65535, $len));
        return [
            $fieldSlug => [
                'type' => 'VARCHAR',
                'constraint' => min($len, 255),
                'null' => true,
            ],
        ];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $placeholder = $config['placeholder'] ?? '';
        $max = (int)($config['max_length'] ?? 0);
        $attrs = '';
        if ($placeholder !== '') $attrs .= ' placeholder="' . $this->esc($placeholder) . '"';
        if ($max > 0) $attrs .= ' maxlength="' . $max . '"';
        $control = '<input id="' . $this->esc($name) . '" class="form-control" name="' . $this->esc($name) . '" value="' . $this->esc($value ?? '') . '"' . $attrs . '>';
        return $this->wrap($name, $label, $control, $meta['help'] ?? null);
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        $v = trim((string)$value);
        return $v === '' ? null : $v;
    }
}
