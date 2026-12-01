<?php

declare(strict_types=1);

if (! function_exists('generate_random_string')) {
    /**
     * Generates a random string, from a set of characters chosen by `$type`: `ALPHA` (uppercase letters), `ALPHA_LOWER`
     * (lowercase letters), `NUMERIC` (digits) or `ALPHANUMERIC`. Any other value of `$type` gives the `ALPHANUMERIC` set,
     * which is the letters of both cases and the digits, without the lowercase `l`. Unlike `Str::random()`, the set can be
     * limited. It draws with `random_int()`.
     *
     * @param int    $length The number of characters.
     * @param string $type   The set of characters.
     *
     * @return string The random string.
     */
    function generate_random_string(int $length = 25, string $type = 'ALPHANUMERIC'): string
    {
        $characters = match ($type) {
            'ALPHA'       => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            'ALPHA_LOWER' => 'abcdefghijklmnopqrstuvwxyz',
            'NUMERIC'     => '0123456789',
            default       => 'abcdefghijkmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',
        };

        $maxIndex = strlen($characters) - 1;
        $result   = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= $characters[random_int(0, $maxIndex)];
        }

        return $result;
    }
}
