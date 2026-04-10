<?php

if (! function_exists('vw_form')) {
    function vw_form(string $slug, array $old = [], array $errors = []): string
    {
        return service('forms')->render($slug, $old, $errors);
    }
}
