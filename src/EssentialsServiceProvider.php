<?php

declare(strict_types=1);

namespace Zairakai\LaravelEssentials;

use Illuminate\Support\ServiceProvider;
use Zairakai\LaravelEssentials\Macros\StrMacros;

/**
 * Registers the package: the macros of `Str` and `Stringable` are added when the application boots. The helper functions need no
 * registration, Composer loads them (the `files` of `composer.json`).
 */
class EssentialsServiceProvider extends ServiceProvider
{
    /**
     * Adds the macros `isEmail`, `isIp`, `isMac` and `isBase64` to `Str` and to `Stringable`.
     */
    public function boot(): void
    {
        StrMacros::register();
    }

    /**
     * Registers nothing: the package has no binding and no config.
     */
    public function register(): void {}
}
