# Symfony Kirby Bundle

Integrates Kirby CMS into Symfony as a fallback router. Symfony routes have priority, unmatched routes are handled by Kirby.

## Requirements

- PHP 8.2+ (Symfony 8 requires PHP 8.4+)
- Symfony 7.4 or 8.x
- Kirby CMS 5.2+

## Installation

Symfony's default `composer.json` contains a `replace` section for polyfills that conflicts with Kirby. These polyfills are not needed anyway since PHP 8.2 is the minimum requirement. Update it to only keep `ctype` and `iconv`:

```json
{
    "replace": {
        "symfony/polyfill-ctype": "*",
        "symfony/polyfill-iconv": "*"
    }
}
```

Then install:

```bash
composer require svenkrefeld/symfony-kirby-bundle
```

## Configuration

### 1. Import routes

```yaml
# config/routes/symfony_kirby.yaml
symfony_kirby:
    resource: '@SymfonyKirbyBundle/config/routes.php'
```

### 2. Configure paths (optional)

```yaml
# config/packages/symfony_kirby.yaml
symfony_kirby:
    roots:
        content: '%kernel.project_dir%/content'
        site: '%kernel.project_dir%/site'
        storage: '%kernel.project_dir%/var/kirby'
```

### 3. Security firewall

```yaml
# config/packages/security.yaml
security:
    firewalls:
        kirby:
            pattern: ^/(panel|api|media)/
            security: false
        # ... other firewalls
```

### 4. Create directories

```bash
mkdir -p content/home
mkdir -p site/{blueprints/pages,config,snippets,templates}
mkdir -p var/kirby/{accounts,cache,sessions}
```

### 5. Add to .gitignore

```gitignore
###> getkirby/cms ###
/public/media/
/var/kirby/
###< getkirby/cms ###
```

## Kirby Configuration

Create `site/config/config.php`:

```php
<?php

return [
    'debug' => ($_ENV['APP_ENV'] ?? 'prod') === 'dev',
    'panel' => [
        'install' => true, // Set to false in production
    ],
];
```

## Routing Behavior

| URL | Handler |
|-----|---------|
| Symfony routes | Symfony (priority) |
| `/panel/*` | Kirby Panel |
| `/api/*` | Kirby API |
| `/media/*` | Kirby Media |
| Everything else | Kirby (fallback) |

## License

MIT
