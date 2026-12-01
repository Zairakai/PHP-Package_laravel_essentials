<?php

declare(strict_types=1);

if (! function_exists('recursive_array_replace')) {
    /**
     * Replaces `$find` by `$replace` in a string, or in the string values of an array and of the arrays inside it. With
     * `$inKeys`, it replaces in the string keys and leaves the values as they are.
     *
     * @param string                         $find    What to look for.
     * @param string                         $replace What to put instead.
     * @param array<array-key, mixed>|string $data    The string, or the array to go through.
     * @param bool                           $inKeys  `true` to replace in the keys instead of the values.
     *
     * @return array<array-key, mixed>|string The string or the array, with the replacements.
     */
    function recursive_array_replace(
        string $find,
        string $replace,
        array|string $data,
        bool $inKeys = false,
    ): array|string {
        if (is_string($data)) {
            return $inKeys
                ? $data
                : str_replace(
                    $find,
                    $replace,
                    $data,
                );
        }

        $result = [];

        foreach ($data as $key => $value) {
            $newKey = $inKeys && is_string($key)
                ? str_replace(
                    $find,
                    $replace,
                    $key,
                )
                : $key;

            $result[$newKey] = is_array($value) || is_string($value)
                ? recursive_array_replace(
                    $find,
                    $replace,
                    $value,
                    $inKeys,
                )
                : $value;
        }

        return $result;
    }
}
