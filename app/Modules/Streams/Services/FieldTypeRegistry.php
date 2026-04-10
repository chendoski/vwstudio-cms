<?php

namespace App\Modules\Streams\Services;

use App\Modules\Streams\FieldTypes\FieldTypeInterface;
use App\Modules\Streams\FieldTypes\TextField;
use App\Modules\Streams\FieldTypes\TextareaField;
use App\Modules\Streams\FieldTypes\BooleanField;
use App\Modules\Streams\FieldTypes\EmailField;
use App\Modules\Streams\FieldTypes\SelectField;
use App\Modules\Streams\FieldTypes\NumberField;
use App\Modules\Streams\FieldTypes\DateTimeField;
use App\Modules\Streams\FieldTypes\UrlField;

class FieldTypeRegistry
{
    /** @var array<string, FieldTypeInterface> */
    private array $types = [];

    public function __construct()
    {
        // Register built-in types
        $this->register(new TextField());
        $this->register(new TextareaField());
        $this->register(new BooleanField());
        $this->register(new EmailField());
        $this->register(new SelectField());
        $this->register(new NumberField());
        $this->register(new DateTimeField());
        $this->register(new UrlField());
    }

    public function register(FieldTypeInterface $type): void
    {
        $this->types[$type->type()] = $type;
    }

    public function get(string $type): ?FieldTypeInterface
    {
        return $this->types[$type] ?? null;
    }

    /** @return array<string, FieldTypeInterface> */
    public function all(): array
    {
        return $this->types;
    }
}
