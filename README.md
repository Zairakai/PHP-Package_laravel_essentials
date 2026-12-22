<p align="center">
  <img src="https://gitlab.com/zairakai/php-packages/laravel-essentials/-/raw/main/assets/banner.png" width="720" alt="Laravel Essentials: helper functions and string macros for Laravel" style="display: block; width: 100%; max-width: 720px; margin: 0 auto;">
</p>

# Laravel Essentials

[![Main][pipeline-main-badge]][pipeline-main-link]
[![Develop][pipeline-develop-badge]][pipeline-develop-link]
[![Coverage][coverage-badge]][coverage-link]

[![GitLab Release][gitlab-release-badge]][gitlab-release]
[![Packagist][packagist-badge]][packagist]
[![Docs][docs-badge]][docs]
[![Downloads][downloads-badge]][packagist]
[![License][license-badge]][license]

[![PHP][php-badge]][php]
[![Laravel][laravel-badge]][laravel]
[![Static Analysis][phpstan-badge]][phpstan]
[![Code Style][pint-badge]][pint]

Essential Laravel helpers and Str macros with zero duplication and practical defaults.

## Features

- **Boolean helpers**: `is_true()`, `is_false()`
- **Math helpers**: `is_even()`, `is_odd()`
- **String helpers**: `generate_random_string()`
- **Format helpers**: `number_format_locale()`
- **Filesystem helpers**: `sanitize_filename()`
- **Validation helpers**: `is_valid_email()`, `is_valid_ip()`, `is_valid_mac()`, `is_valid_base64()`
- **Array helpers**: `recursive_array_replace()`
- **Str macros**: `Str::isEmail()`, `Str::isIp()`, `Str::isMac()`, `Str::isBase64()`
- **Stringable macros**: `Str::of(...)->isEmail()` and equivalents
- **Auto-loaded**: helpers and macros are registered by the service provider

## Documentation

The [documentation site][docs] has the guides (the requirements, the installation and examples of every helper and macro) and the reference of every function and class, read from the source.

## Install

```bash
composer require zairakai/laravel-essentials
```

No additional configuration is needed: the helpers are available globally after the install.

### PHPStan

With Larastan, PHPStan finds the macros by itself. Without it (in a package, for example), include their declaration:

```neon
includes:
  - vendor/zairakai/laravel-essentials/extension.neon
```

With Larastan and the strict rules, a macro of `Stringable` is reported as `staticMethod.dynamicCall`: Larastan treats every
macro written as a closure as a static method.

## Development

See [CONTRIBUTING.md][contributing] for the workflow and the quality standards. `composer install` and `make install-hooks` set the package up.

```bash
make quality        # Pint, PHPStan and Markdownlint (with the rest of the gate)
make quality-fast   # Pint, PHPStan and Markdownlint
make quality-fix    # every automatic fix
make test           # PHPUnit
make test-ci        # PHPUnit with the coverage and the junit report (build/logs)
make bats           # the structure tests of the repository
make ci             # the whole gate: quality, tests and Bats
```

The configuration of each tool is in `config/dev-tools/`, one file per setting (PHPStan, Pint, PHPUnit, Rector, PHPInsights). The root holds only the thin `.markdownlint.json` and the `.markdownlintignore`. These files come from [laravel-dev-tools][dev-tools]: `make setup-check` tells which ones are late on the package (`make setup-update` publishes them again), and `make config-check` that no file sits where its tool does not read it.

## Statistics

<details>
<summary>Show the statistics</summary>

<p style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 8px; max-width: 888px; margin: 0 auto;">
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/projects/laravel-essentials.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Statistics of laravel-essentials" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-essentials/activity.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Activity of laravel-essentials" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-essentials/punch-card.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Punch card of laravel-essentials" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-essentials/releases.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Releases of laravel-essentials" />
</p>

</details>

## Getting Help

[![License][license-badge]][license]
[![Security Policy][security-badge]][security]
[![Issues][issues-badge]][issues]

**Made by [Zairakai][ecosystem]**

<!-- Reference Links -->
[pipeline-main-badge]: https://gitlab.com/zairakai/php-packages/laravel-essentials/badges/main/pipeline.svg?ignore_skipped=true&key_text=Main
[pipeline-main-link]: https://gitlab.com/zairakai/php-packages/laravel-essentials/commits/main
[pipeline-develop-badge]: https://gitlab.com/zairakai/php-packages/laravel-essentials/badges/develop/pipeline.svg?ignore_skipped=true&key_text=Develop
[pipeline-develop-link]: https://gitlab.com/zairakai/php-packages/laravel-essentials/commits/develop
[coverage-badge]: https://gitlab.com/zairakai/php-packages/laravel-essentials/badges/main/coverage.svg
[coverage-link]: https://gitlab.com/zairakai/php-packages/laravel-essentials/-/commits/main
[gitlab-release-badge]: https://img.shields.io/gitlab/v/release/zairakai/php-packages/laravel-essentials?logo=gitlab
[gitlab-release]: https://gitlab.com/zairakai/php-packages/laravel-essentials/-/releases
[packagist-badge]: https://img.shields.io/packagist/v/zairakai/laravel-essentials
[packagist]: https://packagist.org/packages/zairakai/laravel-essentials
[downloads-badge]: https://img.shields.io/packagist/dt/zairakai/laravel-essentials
[license-badge]: https://img.shields.io/badge/license-MIT-blue.svg
[license]: ./LICENSE
[security-badge]: https://img.shields.io/badge/security-scanned-green.svg
[security]: ./SECURITY.md
[issues-badge]: https://img.shields.io/gitlab/issues/open-raw/zairakai%2Fphp-packages%2Flaravel-essentials?logo=gitlab&label=Issues
[issues]: https://gitlab.com/zairakai/php-packages/laravel-essentials/-/issues
[php-badge]: https://img.shields.io/badge/php-8.4-blue?logo=php
[php]: https://www.php.net
[laravel-badge]: https://img.shields.io/badge/Laravel-12%20%7C%2013-red?logo=laravel
[laravel]: https://laravel.com
[phpstan-badge]: https://img.shields.io/badge/static%20analysis-phpstan-5B2C6F.svg?logo=php
[phpstan]: https://phpstan.org
[pint-badge]: https://img.shields.io/badge/code%20style-pint-22C55E.svg
[pint]: https://laravel.com/docs/pint
[ecosystem]: https://gitlab.com/zairakai
[contributing]: ./CONTRIBUTING.md
[dev-tools]: https://gitlab.com/zairakai/php-packages/laravel-dev-tools
[docs]: https://laravel-essentials-cfbccf.gitlab.io
[docs-badge]: https://img.shields.io/badge/docs-online-blue
