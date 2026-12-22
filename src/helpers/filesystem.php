<?php

declare(strict_types=1);

use Illuminate\Support\Str;

if (! function_exists('sanitize_filename')) {
    /**
     * Makes a file name that can be used in a path: the accented letters become their base letter, then every character that
     * is not a letter, a digit, `_`, `-` or `.` is removed. The dots and hyphens at the start are removed, so the result
     * is never `.`, `..`, a hidden file or a name that a command reads as an option. The dots at the end are removed, and a
     * name reserved by Windows (`CON`, `NUL`, `COM1`…) gets a `_` in front. The name is cut at 255 bytes, and its extension
     * is kept.
     *
     * The extension and the content are not checked: validate them before an uploaded file is stored where it can run.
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
            Str::ascii($filename),
        ) ?? '';

        $filename = rtrim(ltrim($filename, '.-'), '.');

        if ('' === $filename) {
            return 'file';
        }

        if (1 === preg_match('/^(?:con|prn|aux|nul|com[1-9]|lpt[1-9])(?:\.|$)/i', $filename)) {
            $filename = '_' . $filename;
        }

        if (strlen($filename) <= 255) {
            return $filename;
        }

        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $suffix    = '' === $extension || strlen($extension) > 253
            ? ''
            : '.' . $extension;

        // The cut can leave a dot at the end.
        return rtrim(substr($filename, 0, 255 - strlen($suffix)) . $suffix, '.');
    }
}
