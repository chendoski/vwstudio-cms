<?php

namespace App\Modules\Streams\FieldTypes;

class EmailField extends TextField
{
    public function type(): string { return 'email'; }

    public function label(): string { return 'Email'; }

    public function rules(array $config = [], array $meta = []): array
    {
        return ['valid_email'];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $placeholder = $config['placeholder'] ?? '';
        $attrs = $placeholder !== '' ? ' placeholder="' . $this->esc($placeholder) . '"' : '';
        $control = '<input id="' . $this->esc($name) . '" class="form-control" type="email" name="' . $this->esc($name) . '" value="' . $this->esc($value ?? '') . '"' . $attrs . '>';
        return $this->wrap($name, $label, $control, $meta['help'] ?? null);
    }
}
