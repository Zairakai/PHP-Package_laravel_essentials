<?php

declare(strict_types=1);

use Illuminate\Support\Str;

function uses_every_macro(string $value): bool
{
    $a = Str::isEmail($value);
    $b = Str::of($value)->isIp();
    $c = Str::of($value)->trim()->isMac();

    return $a && $b && $c && Str::isBase64($value);
}
