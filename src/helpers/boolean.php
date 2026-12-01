<?php

declare(strict_types=1);

if (! function_exists('is_true')) {
    /**
     * Whether the value is strictly `true`: `1`, `'1'` and `'true'` are not.
     *
     * @param mixed $value The value to test.
     *
     * @return bool `true` only when the value is the boolean `true`.
     */
    function is_true(mixed $value): bool
    {
        return true === $value;
    }
}

if (! function_exists('is_false')) {
    /**
     * Whether the value is strictly `false`: `0`, `''`, `null` and `[]` are not.
     *
     * @param mixed $value The value to test.
     *
     * @return bool `true` only when the value is the boolean `false`.
     */
    function is_false(mixed $value): bool
    {
        return false === $value;
    }
}
