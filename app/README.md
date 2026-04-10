# Torched Email Templates Module (Loader-Aware)

This package refactors the Email Templates module to work with a Torched-style module loader.

## Added files

- `app/Modules/EmailTemplates/Module.php`
- `app/Services/ModuleLoader.php`
- `app/Config/Services.module_loader.stub.php`
- `app/Config/Routes.module_loader.stub.php`

## Wiring into Torched

### 1) Register the service

Copy the method from `app/Config/Services.module_loader.stub.php` into your existing `app/Config/Services.php` class.

### 2) Register module routes

Add the line from `app/Config/Routes.module_loader.stub.php` near the end of your existing `app/Config/Routes.php`.

### 3) Build the admin menu from discovered modules

Example:

```php
$menu = service('moduleLoader')->navigation();
```

Email Templates will appear under the `structure` section with the route `/admin/templates`.

### 4) Surface permissions centrally

Example:

```php
$permissions = service('moduleLoader')->permissions();
```

### 5) Run migrations and seeders

```bash
php spark migrate
php spark db:seed App\\Modules\\EmailTemplates\\Database\\Seeds\\EmailTemplatesDefaultsSeeder
```

## Notes

- The module folder is `EmailTemplates`, but the Pyro-compatible admin slug remains `templates`.
- This module preserves the `email_templates` table and legacy `/admin/templates` URL.
- Menu placement is `structure`, matching Torched's admin convention.
