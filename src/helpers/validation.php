<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Validation Helpers
|--------------------------------------------------------------------------
|
| Validators that don't exist in Laravel's Str:: class:
| - isEmail, isIp, isMac, isBase64
|
| For JSON/URL/UUID, use native: Str::isJson(), Str::isUrl(), Str::isUuid()
|
*/

if (! function_exists('is_valid_email')) {
    /**
     * Whether the string is a valid email address, by `filter_var()` with `FILTER_VALIDATE_EMAIL`. It does not check that
     * the domain exists.
     *
     * @param string $value The string to test.
     *
     * @return bool `true` when the address is valid.
     */
    function is_valid_email(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (! function_exists('is_valid_ip')) {
    /**
     * Whether the string is a valid IP address, IPv4 or IPv6, by `filter_var()` with `FILTER_VALIDATE_IP`.
     *
     * @param string $value The string to test.
     *
     * @return bool `true` when the address is valid.
     */
    function is_valid_ip(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_IP) !== false;
    }
}

if (! function_exists('is_valid_mac')) {
    /**
     * Whether the string is a valid MAC address, by `filter_var()` with `FILTER_VALIDATE_MAC`.
     *
     * @param string $value The string to test.
     *
     * @return bool `true` when the address is valid.
     */
    function is_valid_mac(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_MAC) !== false;
    }
}

if (! function_exists('is_valid_base64')) {
    /**
     * Whether the string is base64 as it is written by `base64_encode()`: it is decoded in strict mode and encoded again,
     * and the result must be the string itself. An empty string is not valid.
     *
     * @param string $value The string to test.
     *
     * @return bool `true` when the string is valid base64.
     */
    function is_valid_base64(string $value): bool
    {
        if ('' === $value) {
            return false;
        }

        $decoded = base64_decode($value, true);

        return false !== $decoded && base64_encode($decoded) === $value;
    }
}
