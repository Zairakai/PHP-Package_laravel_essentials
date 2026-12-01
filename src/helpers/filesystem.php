<?php

declare(strict_types=1);

if (! function_exists('sanitize_filename')) {
    /**
     * Removes every character of a file name that is not a letter, a digit, `_`, `-` or `.`. The name is not shortened, and
     * the dots stay.
     *
     * @param string $filename The file name to clean.
     *
     * @return string The cleaned name, or `file` when nothing is left.
     */
    function sanitize_filename(string $filename): string
    {
        $filename = preg_replace(
            '/[^a-zA-Z0-9_\-.]/',
            '',
            $filename,
        ) ?? '';

        return '' === $filename
            ? 'file'
            : $filename;
    }
}
