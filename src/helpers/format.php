<?php

declare(strict_types=1);

if (! function_exists('number_format_locale')) {
    /**
     * Formats a number with the separators that are given: the French ones by default (a comma for the decimals and a
     * no-break space, U+00A0, for the thousands, so that a number is not cut at the end of a line).
     *
     * @param float|int $number             The number to format.
     * @param int       $decimals           The number of decimals.
     * @param string    $decimalSeparator   The separator of the decimals.
     * @param string    $thousandsSeparator The separator of the thousands.
     *
     * @return string The formatted number.
     */
    function number_format_locale(
        float|int $number,
        int $decimals = 0,
        string $decimalSeparator = ',',
        string $thousandsSeparator = "\u{00A0}",
    ): string {
        return number_format(
            (float) $number,
            $decimals,
            $decimalSeparator,
            $thousandsSeparator,
        );
    }
}
