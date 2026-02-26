# Static Analysis & Pre-Commit

## Installed tools

- PHPStan: `vendor/bin/phpstan`
- PHP_CodeSniffer / PHPCBF: `vendor/bin/phpcs`, `vendor/bin/phpcbf`
- PHP-CS-Fixer: `vendor/bin/php-cs-fixer`
- Deptrac (architecture boundaries): `vendor/bin/deptrac`

## Config files

- `phpstan.neon.dist`
- `phpcs.xml.dist`
- `.php-cs-fixer.dist.php`
- `deptrac.yaml`

## Run checks manually

- Full checks (auto-detect local PHP or Docker): `bin/static-check`
- Staged-only checks: `bin/static-check --staged`
- Composer entrypoint: `composer lint:all`
- Run architecture dependency check only: `composer lint:deptrac`

## Auto-fix

- `composer fix:phpcbf`
- `composer fix:cs-fixer`
- `composer fix:all`

## Pre-commit hook

Tracked hook: `.githooks/pre-commit`  
Install once per clone:

```bash
composer hooks:install
```

This sets `core.hooksPath=.githooks` and runs staged PHP checks before commit.
