<?php

declare(strict_types=1);

if (! function_exists('is_even')) {
    /**
     * Whether the number is even.
     *
     * @param int $number The number to test.
     *
     * @return bool `true` when the number is divisible by 2.
     */
    function is_even(int $number): bool
    {
        return $number % 2 === 0;
    }
}

if (! function_exists('is_odd')) {
    /**
     * Whether the number is odd (a negative odd number too).
     *
     * @param int $number The number to test.
     *
     * @return bool `true` when the number is not divisible by 2.
     */
    function is_odd(int $number): bool
    {
        return $number % 2 !== 0;
    }
}
